#!/bin/sh
set -eu

port="${PORT:-10000}"
sed -i "s/Listen 80/Listen $port/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:$port>/" /etc/apache2/sites-available/000-default.conf

mkdir -p storage/app/public
chown -R www-data:www-data storage/app/public
su -s /bin/sh www-data -c 'php artisan migrate --force'
if [ ! -e public/storage ]; then
    php artisan storage:link
fi
exec apache2-foreground
