#!/bin/sh
# Publie dans Amazon ECR l'image déjà validée par le pipeline.
set -eu
umask 077
: "${IMAGE_TAG:?IMAGE_TAG is required}"
# shellcheck source=ci/lib/aws.sh
. ci/lib/aws.sh

# Les identifiants Docker sont temporaires et supprimés à la fin.
DOCKER_CONFIG=$(mktemp -d)
export DOCKER_CONFIG
trap 'rm -rf "$DOCKER_CONFIG"' EXIT

repository=$(ecr_repository_uri)
test -n "$repository"
password=$(aws ecr get-login-password)
printf '%s' "$password" | docker login --username AWS --password-stdin "${repository%%/*}"
unset password
docker tag "it-hub-ma:$IMAGE_TAG" "$repository:$IMAGE_TAG"
docker push "$repository:$IMAGE_TAG"
docker rmi "$repository:$IMAGE_TAG" >/dev/null
echo "Published: $ECR_REPOSITORY:$IMAGE_TAG"
