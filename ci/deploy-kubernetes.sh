#!/bin/sh
set -eu
umask 077

: "${BUILD_NUMBER:?BUILD_NUMBER is required}"
kubeconfig=${KUBECONFIG:-/var/jenkins_home/kubeconfig-local}
work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
trap 'exit 130' INT
trap 'exit 143' TERM

k() {
    kubectl --kubeconfig="$kubeconfig" "$@"
}

# Save the full previous pod template, including its probes and image.
k get deployment web -n it-hub -o jsonpath='{.spec.template}' > "$work/template.json"
test -s "$work/template.json"
k get deployment web -n it-hub -o jsonpath='{.spec.replicas}' > "$work/replicas"
replicas=$(cat "$work/replicas")
case "$replicas" in ''|*[!0-9]*) echo 'Invalid replica count' >&2; exit 1;; esac
{
    printf '[{"op":"replace","path":"/spec/template","value":'
    cat "$work/template.json"
    printf '},{"op":"replace","path":"/spec/replicas","value":%s}]' "$replicas"
} > "$work/rollback.json"

# Apply the versioned manifest with the new image and probes in a single rollout.
cp k8s/app.yaml k8s/web-probes-patch.yaml "$work/"
cat > "$work/kustomization.yaml" <<EOF
resources:
  - app.yaml
patches:
  - path: web-probes-patch.yaml
    target:
      kind: Deployment
      name: web
images:
  - name: it-hub-ma
    newTag: "$BUILD_NUMBER"
EOF

if k apply -k "$work" &&
   k apply -f k8s/monitoring-rules.yaml &&
   k apply -f k8s/slo-rules.yaml &&
   k apply -f k8s/mysql-backup.yaml &&
   k rollout status deployment/web -n it-hub --timeout=180s &&
   k exec -n it-hub deployment/web -- php -r '
       foreach (["live" => "alive", "ready" => "ready"] as $probe => $expected) {
           $body = @file_get_contents("http://127.0.0.1/health/" . $probe . ".php");
           if ($body !== $expected) { fwrite(STDERR, "Health check failed: " . $probe . PHP_EOL); exit(1); }
       }
       echo "HTTP smoke checks passed" . PHP_EOL;
   '; then
    echo 'Deployment validated.'
else
    echo 'Deployment failed. Restoring the previous pod template.' >&2
    if k patch deployment/web -n it-hub --type=json --patch-file="$work/rollback.json" &&
       k rollout status deployment/web -n it-hub --timeout=180s; then
        echo 'Previous deployment restored.' >&2
    else
        echo 'Rollback failed. Manual intervention is required.' >&2
    fi
    exit 1
fi
