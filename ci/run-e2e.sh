#!/bin/sh
set -eu
set +x

# Each run has its own network, containers and disposable MySQL storage.
id=$(cut -c1-12 /proc/sys/kernel/random/uuid)
prefix="ithub-e2e-$id"
web_image="it-hub-ma:${IMAGE_TAG:?IMAGE_TAG is required}"
test_image="it-hub-e2e:$IMAGE_TAG"

reports=${REPORTS_DIR:-reports}
mkdir -p "$reports"

cleanup() {
    docker cp "$prefix-tests:/tests-app/playwright-report" "$reports/" >/dev/null 2>&1 || true
    docker rm -f -v "$prefix-tests" "$prefix-web" "$prefix-db" >/dev/null 2>&1 || true
    docker network rm "$prefix" >/dev/null 2>&1 || true
}
trap cleanup EXIT
trap 'exit 130' INT
trap 'exit 143' TERM

docker build -f Dockerfile.e2e -t "$test_image" .

DB_NAME=ithub_marocain
DB_USER=ithub_e2e
DB_PASSWORD=$(cat /proc/sys/kernel/random/uuid)
MYSQL_ROOT_PASSWORD=$(cat /proc/sys/kernel/random/uuid)
ADMIN_USERNAME=e2e-admin
ADMIN_PASSWORD=$(cat /proc/sys/kernel/random/uuid)
MYSQL_DATABASE=$DB_NAME
MYSQL_USER=$DB_USER
MYSQL_PASSWORD=$DB_PASSWORD
export DB_NAME DB_USER DB_PASSWORD MYSQL_ROOT_PASSWORD MYSQL_DATABASE MYSQL_USER MYSQL_PASSWORD ADMIN_USERNAME ADMIN_PASSWORD

docker network create "$prefix" >/dev/null
docker create --name "$prefix-db" --network "$prefix" --network-alias db \
    -e MYSQL_DATABASE -e MYSQL_USER -e MYSQL_PASSWORD -e MYSQL_ROOT_PASSWORD mysql:8.0 >/dev/null
docker cp schema.sql "$prefix-db:/docker-entrypoint-initdb.d/01-schema.sql"
docker cp schema_users.sql "$prefix-db:/docker-entrypoint-initdb.d/02-schema-users.sql"
docker cp sample_events.sql "$prefix-db:/docker-entrypoint-initdb.d/03-sample-events.sql"
docker start "$prefix-db" >/dev/null

ready=0
for _ in $(seq 1 90); do
    if docker exec "$prefix-db" sh -c 'mysqladmin ping -h 127.0.0.1 -uroot -p"$MYSQL_ROOT_PASSWORD" --silent' >/dev/null 2>&1; then
        ready=1
        break
    fi
    sleep 2
done
if [ "$ready" != 1 ]; then echo 'MySQL did not become ready'; exit 1; fi

docker run -d --name "$prefix-web" --network "$prefix" --network-alias web \
    -e DB_HOST=db -e DB_PORT=3306 -e DB_NAME -e DB_USER -e DB_PASSWORD \
    -e ADMIN_USERNAME -e ADMIN_PASSWORD "$web_image" >/dev/null

ready=0
for _ in $(seq 1 60); do
    if docker exec "$prefix-web" php -r 'exit(@file_get_contents("http://127.0.0.1/") === false ? 1 : 0);' >/dev/null 2>&1; then
        ready=1
        break
    fi
    sleep 2
done
if [ "$ready" != 1 ]; then echo 'Web application did not become ready'; exit 1; fi

docker run --name "$prefix-tests" --ipc=host --network "$prefix" -e APP_BASE_URL=http://web \
    -e E2E_DISPOSABLE_DB=1 -e ADMIN_USERNAME -e ADMIN_PASSWORD "$test_image"
