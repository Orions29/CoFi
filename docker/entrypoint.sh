#!/bin/sh
set -e

UPLOAD_DIR="/var/www/html/public/uploads"
SEED_DIR="/opt/cofi-seed-uploads"

mkdir -p "$UPLOAD_DIR/cafe_image" /var/www/html/logs

# When a fresh Docker volume is mounted over public/uploads, copy the images
# that were baked into the image so the seeded database references still work.
if [ -z "$(ls -A "$UPLOAD_DIR/cafe_image" 2>/dev/null)" ] && [ -d "$SEED_DIR" ]; then
    cp -a "$SEED_DIR"/. "$UPLOAD_DIR"/
fi

if [ "$(id -u)" = "0" ]; then
    chown -R www-data:www-data "$UPLOAD_DIR" /var/www/html/logs
    chmod -R u+rwX,g+rwX "$UPLOAD_DIR" /var/www/html/logs
fi

exec "$@"
