#!/bin/sh
# Déploie une variante Kustomize (local, staging ou eks).
# Si le déploiement web échoue, la version précédente est restaurée.
set -eu
umask 077

: "${IMAGE_TAG:?IMAGE_TAG is required}"
overlay=${OVERLAY:-local}
image=${IMAGE_REPOSITORY:-it-hub-ma}
kubeconfig=${KUBECONFIG:-/var/jenkins_home/kubeconfig-local}

case "$overlay" in
    local) ns=it-hub ;;
    staging) ns=it-hub-staging ;;
    eks) ns=it-hub-eks ;;
    *) echo "Unknown overlay: $overlay" >&2; exit 1 ;;
esac

work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
trap 'exit 130' INT
trap 'exit 143' TERM

k() {
    kubectl --kubeconfig="$kubeconfig" "$@"
}

# 1. Prérequis créés par ci/bootstrap-namespace.ps1.
k get secret it-hub-secrets -n "$ns" -o name >/dev/null
k get configmap mysql-init -n "$ns" -o name >/dev/null

# 2. Sauvegarde du modèle de pod actuel, avec son image et ses sondes.
previous=$(k get deployment web -n "$ns" --ignore-not-found -o name)
if [ -n "$previous" ]; then
    k get deployment web -n "$ns" -o jsonpath='{.spec.template}' > "$work/template.json"
    test -s "$work/template.json"
    replicas=$(k get deployment web -n "$ns" -o jsonpath='{.spec.replicas}')
    case "$replicas" in ''|*[!0-9]*) echo 'Invalid replica count' >&2; exit 1;; esac
    {
        printf '[{"op":"replace","path":"/spec/template","value":'
        cat "$work/template.json"
        printf '},{"op":"replace","path":"/spec/replicas","value":%s}]' "$replicas"
    } > "$work/rollback.json"
fi

# 3. Manifeste final : variante choisie et image de ce build.
cp -R k8s "$work/k8s"
mkdir "$work/k8s/release"
cat > "$work/k8s/release/kustomization.yaml" <<EOF
apiVersion: kustomize.config.k8s.io/v1beta1
kind: Kustomization
resources:
  - ../overlays/$overlay
images:
  - name: it-hub-ma
    newName: $image
    newTag: "$IMAGE_TAG"
EOF

# 4. Règles d'alerte, appliquées seulement là où Prometheus Operator est installé.
if [ "$overlay" = local ]; then
    k apply -k monitoring/local
fi

smoke_test() {
    # shellcheck disable=SC2016
    k exec -n "$ns" deployment/web -- php -r '
        $checks = [
            "http://127.0.0.1/health/live.php" => "alive",
            "http://127.0.0.1/health/ready.php" => "ready",
            "http://web/health/ready.php" => "ready",
        ];
        foreach ($checks as $url => $expected) {
            if (@file_get_contents($url) !== $expected) {
                fwrite(STDERR, "Health check failed: " . $url . PHP_EOL);
                exit(1);
            }
        }
        echo "HTTP smoke checks passed" . PHP_EOL;
    '
}

# 5. Déploiement : base de données, application, puis contrôles HTTP.
if k apply -k "$work/k8s/release" &&
   k rollout status statefulset/db -n "$ns" --timeout=300s &&
   k rollout status deployment/web -n "$ns" --timeout=300s &&
   smoke_test; then
    echo "Deployment validated: $image:$IMAGE_TAG ($ns)"
    exit 0
fi

k get pods -n "$ns" -o wide >&2 || true
k get events -n "$ns" --sort-by=.lastTimestamp 2>/dev/null | tail -n 20 >&2 || true
if [ -z "$previous" ]; then
    echo 'First deployment failed. No previous version to restore.' >&2
    exit 1
fi

echo 'Deployment failed. Restoring the previous pod template.' >&2
if k patch deployment/web -n "$ns" --type=json --patch-file="$work/rollback.json" &&
   k rollout status deployment/web -n "$ns" --timeout=300s; then
    echo 'Previous deployment restored.' >&2
else
    echo 'Rollback failed. Manual intervention is required.' >&2
fi
exit 1
