#!/bin/sh
set -eu
k() {
    kubectl --kubeconfig="${KUBECONFIG:-/var/jenkins_home/kubeconfig-local}" "$@"
}
ns=it-hub-staging
ready=$(k get deployment web -n "$ns" -o jsonpath='{.status.readyReplicas}')
case "$ready" in ''|*[!0-9]*) exit 1;; esac
test "$ready" -ge 2
pod=$(k get pods -n "$ns" -l app=web -o jsonpath='{.items[0].metadata.name}')
test -n "$pod"
k delete pod "$pod" -n "$ns" --wait=true --timeout=90s
for i in $(seq 1 60); do
    ready=$(k get pods -n "$ns" -l app=web -o jsonpath='{range .items[*]}{.metadata.name}{" "}{.status.conditions[?(@.type=="Ready")].status}{"\n"}{end}' | grep -c ' True$' || true)
    if [ "${ready:-0}" -ge 2 ]; then
        echo 'Staging recovered to two ready replicas.'
        exit 0
    fi
    sleep 2
done
echo 'Staging recovery timed out.' >&2
exit 1
