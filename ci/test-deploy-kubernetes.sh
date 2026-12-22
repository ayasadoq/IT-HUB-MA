#!/bin/sh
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
      *spec.replicas*) printf '1' ;;
      *) printf '%s' '{"spec":{"containers":[{"name":"web","image":"old"}]}}' ;;
    esac ;;
  exec) test "$FAIL_SMOKE" = 0 ;;
  patch)
    case "$*" in
      *--type=json*) grep -q '"path":"/spec/template"' "${6#--patch-file=}" ;;
    esac ;;
esac
EOF
chmod +x "$work/bin/kubectl"
export PATH="$work/bin:$PATH" CALL_LOG="$work/calls" BUILD_NUMBER=123 KUBECONFIG=mock
export FAIL_SMOKE=0
sh ci/deploy-kubernetes.sh > "$work/success" 2>&1
if grep -q -- '--type=json' "$CALL_LOG"; then echo 'Unexpected rollback' >&2; exit 1; fi
: > "$CALL_LOG"
export FAIL_SMOKE=1
if sh ci/deploy-kubernetes.sh > "$work/failure" 2>&1; then echo 'Expected failure' >&2; exit 1; fi
grep -q -- '--type=json' "$CALL_LOG"
grep -q 'Previous deployment restored' "$work/failure"
echo 'Deployment and rollback simulations passed.'
