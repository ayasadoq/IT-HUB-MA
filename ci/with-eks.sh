#!/bin/sh
# Exécute une commande avec un accès temporaire au cluster EKS (jeton de 15 minutes).
# Exemple : sh ci/with-eks.sh sh ci/test-mysql-persistence.sh it-hub-eks
set -eu
umask 077
# shellcheck source=ci/lib/aws.sh
. ci/lib/aws.sh

work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
trap 'exit 130' INT
trap 'exit 143' TERM

endpoint=$(aws eks describe-cluster --name "$EKS_CLUSTER" --query cluster.endpoint --output text)
ca=$(aws eks describe-cluster --name "$EKS_CLUSTER" --query cluster.certificateAuthority.data --output text)
token=$(aws eks get-token --cluster-name "$EKS_CLUSTER" --output json |
    tr -d '\n' | sed -n 's/.*"token": *"\([^"]*\)".*/\1/p')
test -n "$endpoint"
test -n "$ca"
test -n "$token"

KUBECONFIG="$work/kubeconfig"
IMAGE_REPOSITORY=$(ecr_repository_uri)
export KUBECONFIG IMAGE_REPOSITORY
cat > "$KUBECONFIG" <<EOF
apiVersion: v1
kind: Config
clusters:
  - name: eks
    cluster:
      server: $endpoint
      certificate-authority-data: $ca
users:
  - name: pipeline
    user:
      token: $token
contexts:
  - name: eks
    context:
      cluster: eks
      user: pipeline
current-context: eks
EOF

"$@"
