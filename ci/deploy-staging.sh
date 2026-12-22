#!/bin/sh
set -eu
: "${BUILD_NUMBER:?BUILD_NUMBER is required}"
k() {
    kubectl --kubeconfig="${KUBECONFIG:-/var/jenkins_home/kubeconfig-local}" "$@"
}
# The staging namespace, database initialization ConfigMap and secrets
# must be provisioned separately before enabling this stage.
k get secret it-hub-secrets -n it-hub-staging >/dev/null
k get configmap mysql-init -n it-hub-staging >/dev/null
k apply -k k8s
k set image deployment/web "web=it-hub-ma:$BUILD_NUMBER" -n it-hub-staging
k patch deployment/web -n it-hub-staging --type=strategic --patch-file=k8s/web-probes-patch.yaml
k rollout status statefulset/db -n it-hub-staging --timeout=300s
k rollout status deployment/web -n it-hub-staging --timeout=180s
k exec -n it-hub-staging deployment/web -- php -r 'exit(@file_get_contents("http://127.0.0.1/health/ready.php") === "ready" ? 0 : 1);'
echo 'Staging validated.'
