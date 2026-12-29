#!/bin/sh
# Supprime le pod db-0 et vérifie que les données sont toujours présentes au retour.
# Le volume persistant n'est jamais supprimé. La base est coupée pendant le test.
set -eu
ns=${1:?Usage: test-mysql-persistence.sh NAMESPACE}
k() {
    kubectl --kubeconfig="${KUBECONFIG:-/var/jenkins_home/kubeconfig-local}" "$@"
}
count_rows() {
    # shellcheck disable=SC2016
    k exec -n "$ns" db-0 -- sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot -N -B "$MYSQL_DATABASE" -e "SELECT CONCAT(\"events=\", (SELECT COUNT(*) FROM events), \" users=\", (SELECT COUNT(*) FROM users_public), \" registrations=\", (SELECT COUNT(*) FROM registrations))"'
}
before=$(count_rows)
old_uid=$(k get pod db-0 -n "$ns" -o jsonpath='{.metadata.uid}')
test -n "$before"
test -n "$old_uid"
echo "Before: $before"
k delete pod db-0 -n "$ns" --wait=true --timeout=120s
k rollout status statefulset/db -n "$ns" --timeout=300s
new_uid=$(k get pod db-0 -n "$ns" -o jsonpath='{.metadata.uid}')
if [ "$old_uid" = "$new_uid" ]; then echo 'The pod was not replaced.' >&2; exit 1; fi
after=$(count_rows)
echo "After:  $after"
if [ "$before" != "$after" ]; then
    echo 'Row counts differ (or new data arrived during the test).' >&2
    exit 1
fi
k rollout status deployment/web -n "$ns" --timeout=180s
echo 'MySQL persistence verified.'
