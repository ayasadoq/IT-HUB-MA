#!/bin/sh
# Teste ci/deploy-kubernetes.sh avec un kubectl simulé : succès, échec et premier déploiement.
set -eu
work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
mkdir "$work/bin"
cat > "$work/bin/kubectl" <<'EOF'
#!/bin/sh
set -eu
shift
echo "$*" >> "$CALL_LOG"
case "$1" in
  get)
    case "$*" in
      *--ignore-not-found*) if [ "$FIRST_DEPLOY" = 0 ]; then echo deployment.apps/web; fi ;;
      *spec.replicas*) printf '1' ;;
      *spec.template*) printf '%s' '{"spec":{"containers":[{"name":"web","image":"old"}]}}' ;;
    esac ;;
  apply)
    if [ -f "$3/kustomization.yaml" ] && grep -q newTag "$3/kustomization.yaml"; then
      cat "$3/kustomization.yaml" > "$RELEASE_FILE"
    fi ;;
  exec) test "$FAIL_SMOKE" = 0 ;;
  patch)
    case "$*" in
      *--type=json*) grep -q '"path":"/spec/template"' "${6#--patch-file=}" ;;
    esac ;;
esac
EOF
chmod +x "$work/bin/kubectl"
PATH="$work/bin:$PATH"
CALL_LOG="$work/calls"
RELEASE_FILE="$work/release"
export PATH CALL_LOG RELEASE_FILE IMAGE_TAG=123-abcdef0 KUBECONFIG=mock FIRST_DEPLOY=0 FAIL_SMOKE=0

fail() {
    echo "$1" >&2
    exit 1
}

OVERLAY=local sh ci/deploy-kubernetes.sh > "$work/log" 2>&1 || fail 'Local deployment should succeed'
if grep -q -- '--type=json' "$CALL_LOG"; then fail 'Unexpected rollback'; fi
grep -q 'newTag: "123-abcdef0"' "$RELEASE_FILE" || fail 'Wrong image tag'

OVERLAY=eks IMAGE_REPOSITORY=registry.example/it-hub sh ci/deploy-kubernetes.sh > "$work/log" 2>&1 || fail 'EKS deployment should succeed'
grep -q 'newName: registry.example/it-hub' "$RELEASE_FILE" || fail 'Wrong image repository'
grep -q 'overlays/eks' "$RELEASE_FILE" || fail 'Wrong overlay'

: > "$CALL_LOG"
FAIL_SMOKE=1
if sh ci/deploy-kubernetes.sh > "$work/log" 2>&1; then fail 'Expected failure'; fi
grep -q -- '--type=json' "$CALL_LOG" || fail 'Rollback was not requested'
grep -q 'Previous deployment restored' "$work/log" || fail 'Rollback was not confirmed'

: > "$CALL_LOG"
FIRST_DEPLOY=1
if sh ci/deploy-kubernetes.sh > "$work/log" 2>&1; then fail 'Expected failure on first deployment'; fi
if grep -q -- '--type=json' "$CALL_LOG"; then fail 'Rollback without previous version'; fi

if OVERLAY=unknown sh ci/deploy-kubernetes.sh > "$work/log" 2>&1; then fail 'Unknown overlay accepted'; fi
echo 'Deployment and rollback simulations passed.'
