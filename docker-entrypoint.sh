#!/usr/bin/env bash
set -euo pipefail

# Ensure data and cache dirs exist and have correct ownership/permissions
TARGET_DIRS=(/var/www/html/data /var/www/html/cache)
for d in "${TARGET_DIRS[@]}"; do
  if [ ! -d "$d" ]; then
    mkdir -p "$d"
  fi
  chown -R www-data:www-data "$d" || true
  chmod 0755 "$d" || true
done

# If users.json doesn't exist, create it with safe permissions
if [ ! -f /var/www/html/data/users.json ]; then
  touch /var/www/html/data/users.json
  chown www-data:www-data /var/www/html/data/users.json || true
  chmod 0644 /var/www/html/data/users.json || true
fi

# Delegate to original entrypoint (php:apache image provides docker-php-entrypoint)
exec docker-php-entrypoint "$@"
