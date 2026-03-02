#!/usr/bin/env bash
set -euo pipefail

# Ensure cache dir exists and has correct ownership/permissions
CACHE_DIR=/var/www/html/cache
if [ ! -d "$CACHE_DIR" ]; then
  mkdir -p "$CACHE_DIR"
fi
chown -R www-data:www-data "$CACHE_DIR" || true
chmod 0755 "$CACHE_DIR" || true

# Delegate to original entrypoint (php:apache image provides docker-php-entrypoint)
exec docker-php-entrypoint "$@"
