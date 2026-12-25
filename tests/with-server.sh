#!/usr/bin/env bash
# Runs a command while a temporary PHP dev server for the local WordPress install is up.
# Usage: tests/with-server.sh <wp-dir> <command...>
WP="$1"; shift
PHP_CLI_SERVER_WORKERS=4 php -S 127.0.0.1:8080 -t "$WP" "$(dirname "$WP")/router.php" >/dev/null 2>&1 &
PID=$!
trap 'kill $PID 2>/dev/null' EXIT
for i in $(seq 1 30); do curl -s -o /dev/null http://localhost:8080/robots.txt && break; sleep 0.2; done
"$@"
