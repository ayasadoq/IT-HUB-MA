#!/bin/sh
# Analyse le code avec Trivy : secrets (bloquant), Docker, Kubernetes et Terraform (rapport).
set -eu
trivy=${TRIVY_IMAGE:-aquasec/trivy:0.69.3}
reports=${REPORTS_DIR:-reports}
mkdir -p "$reports"
container=
cleanup() {
    if [ -n "$container" ]; then docker rm -f "$container" >/dev/null 2>&1 || true; fi
}
trap cleanup EXIT

# Jenkins tourne dans un conteneur : les fichiers sont copiés, pas montés.
scan() {
    output=$1
    shift
    container=$(docker create -v trivy-cache:/root/.cache/trivy "$trivy" fs --quiet \
        --skip-dirs .git --skip-dirs node_modules --skip-dirs "$reports" "$@" /src)
    docker cp . "$container:/src" >/dev/null
    status=0
    docker start -a "$container" > "$reports/$output" || status=$?
    cat "$reports/$output"
    cleanup
    container=
    return "$status"
}

scan trivy-configuration.txt --scanners misconfig --severity HIGH,CRITICAL --exit-code 0
if ! scan trivy-secrets.txt --scanners secret --exit-code 1; then
    echo 'Secret detected in the source code (or scan failed).' >&2
    exit 1
fi
echo 'Source scan passed.'
