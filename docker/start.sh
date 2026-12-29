#!/bin/sh
set -eu

if [ -z "${APP_KEY:-}" ]; then
    echo "APP_KEY must be set to a stable Laravel application key." >&2
    exit 1
fi

# Ignore stale MySQL settings left in the hosting dashboard.
export DB_CONNECTION=sqlite
export DB_DATABASE=/var/www/html/storage/app/database.sqlite
unset DB_URL
export APP_ENV=production APP_DEBUG=false
export APP_URL="${APP_URL:-${RENDER_EXTERNAL_URL:-http://localhost:${PORT:-10000}}}"

port="${PORT:-10000}"
sed -i "s/Listen 80/Listen $port/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:$port>/" /etc/apache2/sites-available/000-default.conf

mkdir -p storage/app/public
chown www-data:www-data storage/app
chown -R www-data:www-data storage/app/public
if [ ! -e "$DB_DATABASE" ]; then
    su -s /bin/sh www-data -c 'umask 007; touch /var/www/html/storage/app/database.sqlite'
fi
chown www-data:www-data "$DB_DATABASE"
chmod 660 "$DB_DATABASE"
su -s /bin/sh www-data -c 'php artisan migrate --force'
if [ -n "${BOOTSTRAP_ADMIN_EMAIL:-}" ] || [ -n "${BOOTSTRAP_ADMIN_PASSWORD:-}" ]; then
    su -s /bin/sh www-data -c 'php artisan estates:bootstrap-admin --no-interaction'
fi
if [ ! -e public/storage ]; then
    php artisan storage:link
fi
exec apache2-foreground
