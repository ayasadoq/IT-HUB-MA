#!/bin/sh
# Garde les cinq dernières images produites par Jenkins. Une image utilisée n'est jamais forcée.
set -eu
for repository in it-hub-ma it-hub-e2e; do
    docker images "$repository" --format '{{.Tag}}' |
        grep -E '^[0-9]+(-[0-9a-f]+)?$' | sort -t- -k1,1nr | tail -n +6 |
        while read -r tag; do
            docker rmi "$repository:$tag" >/dev/null 2>&1 || true
        done
done
