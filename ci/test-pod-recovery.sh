#!/bin/sh
# Supprime un pod web et vérifie que Kubernetes revient à deux répliques prêtes.
set -eu
ns=${1:?Usage: test-pod-recovery.sh NAMESPACE}
k() {
    kubectl --kubeconfig="${KUBECONFIG:-/var/jenkins_home/kubeconfig-local}" "$@"
}
ready=$(k get deployment web -n "$ns" -o jsonpath='{.status.readyReplicas}')
case "$ready" in ''|*[!0-9]*) echo 'No ready replica.' >&2; exit 1;; esac
test "$ready" -ge 2
pod=$(k get pods -n "$ns" -l app=web -o jsonpath='{.items[0].metadata.name}')
test -n "$pod"
echo "Deleting $pod in $ns"
k delete pod "$pod" -n "$ns" --wait=true --timeout=90s
for _ in $(seq 1 60); do
    ready=$(k get pods -n "$ns" -l app=web -o jsonpath='{range .items[*]}{.metadata.name}{" "}{.status.conditions[?(@.type=="Ready")].status}{"\n"}{end}' | grep -c ' True$' || true)
    if [ "${ready:-0}" -ge 2 ]; then
        echo 'Web recovered to two ready replicas.'
        exit 0
    fi
    sleep 2
done
echo 'Web recovery timed out.' >&2
exit 1
