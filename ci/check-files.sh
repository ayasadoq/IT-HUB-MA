#!/bin/sh
# Contrôles rapides avant la construction : scripts et manifestes Kubernetes.
set -eu
for script in ci/*.sh ci/lib/*.sh; do
    sh -n "$script"
done
echo 'Shell scripts: syntax OK'

reports=${REPORTS_DIR:-reports}
mkdir -p "$reports"
for target in k8s/overlays/local k8s/overlays/staging k8s/overlays/eks monitoring/local monitoring/eks; do
    kubectl kustomize "$target" > "$reports/$(echo "$target" | tr '/' '-').yaml"
    echo "Manifest rendered: $target"
done
sh ci/test-deploy-kubernetes.sh
