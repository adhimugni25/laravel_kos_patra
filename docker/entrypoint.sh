#!/usr/bin/env bash
set -e

UPLOAD_DIR="${UPLOAD_DIR:-/home/uploads}"
mkdir -p "$UPLOAD_DIR"

if [ ! -L /var/www/html/storage/app/public ]; then
  rm -rf /var/www/html/storage/app/public
  ln -s "$UPLOAD_DIR" /var/www/html/storage/app/public
fi

php artisan storage:link || true
php artisan config:clear || true

exec "$@"
