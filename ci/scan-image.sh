#!/bin/sh
# Analyse l'image web, produit un inventaire (SBOM) et bloque les CVE critiques corrigibles.
set -eu
: "${IMAGE_TAG:?IMAGE_TAG is required}"
reports=${REPORTS_DIR:-reports}
mkdir -p "$reports"

trivy() {
    docker run --rm \
        -v /var/run/docker.sock:/var/run/docker.sock \
        -v trivy-cache:/root/.cache/trivy \
        "${TRIVY_IMAGE:-aquasec/trivy:0.69.3}" image --quiet --image-src docker "$@" "it-hub-ma:$IMAGE_TAG"
}

trivy --scanners vuln --severity HIGH,CRITICAL --exit-code 0 > "$reports/trivy-image.txt"
cat "$reports/trivy-image.txt"
trivy --format cyclonedx > "$reports/sbom.cdx.json"
test -s "$reports/sbom.cdx.json"
trivy --scanners vuln --severity CRITICAL --ignore-unfixed --exit-code 1
echo 'Image scan passed.'
