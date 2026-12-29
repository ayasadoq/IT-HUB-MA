#!/bin/sh
# Supprime le pod db-0 et vérifie que les données sont toujours présentes au retour.
# L'identifiant server_uuid est écrit dans le volume : il changerait si MySQL repartait d'une base neuve.
# Le volume persistant n'est jamais supprimé. La base est coupée pendant le test.
set -eu
ns=${1:?Usage: test-mysql-persistence.sh NAMESPACE}
k() {
    kubectl --kubeconfig="${KUBECONFIG:-/var/jenkins_home/kubeconfig-local}" "$@"
}
database_state() {
    # shellcheck disable=SC2016
    k exec -n "$ns" db-0 -- sh -c 'MYSQL_PWD="$MYSQL_ROOT_PASSWORD" mysql -uroot -N -B "$MYSQL_DATABASE" -e "SELECT CONCAT(\"server=\", @@server_uuid, \" events=\", (SELECT COUNT(*) FROM events), \" users=\", (SELECT COUNT(*) FROM users_public), \" registrations=\", (SELECT COUNT(*) FROM registrations))"'
}
before=$(database_state)
old_uid=$(k get pod db-0 -n "$ns" -o jsonpath='{.metadata.uid}')
test -n "$before"
test -n "$old_uid"
echo "Before: $before"
k delete pod db-0 -n "$ns" --wait=true --timeout=120s
k rollout status statefulset/db -n "$ns" --timeout=300s
new_uid=$(k get pod db-0 -n "$ns" -o jsonpath='{.metadata.uid}')
if [ "$old_uid" = "$new_uid" ]; then echo 'The pod was not replaced.' >&2; exit 1; fi
after=$(database_state)
echo "After:  $after"
if [ "$before" != "$after" ]; then
    echo 'Database state differs (new server, or new data during the test).' >&2
    exit 1
fi
k rollout status deployment/web -n "$ns" --timeout=180s
echo 'MySQL persistence verified.'
