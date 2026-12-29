FROM node:22-bookworm-slim AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY resources ./resources
COPY vite.config.js postcss.config.js tailwind.config.js ./
RUN npm run build

FROM php:8.4-apache-bookworm
RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates git unzip libicu-dev libonig-dev libzip-dev libxml2-dev libsqlite3-dev \
    && docker-php-ext-install -j$(nproc) bcmath intl mbstring zip opcache \
    && (php -m | grep -qi '^pdo_sqlite$' || docker-php-ext-install pdo_sqlite) \
    && (php -m | grep -qi '^sqlite3$' || docker-php-ext-install sqlite3) \
    && (php -m | grep -qi '^dom$' || docker-php-ext-install dom) \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html
COPY . .
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/uploads.ini /usr/local/etc/php/conf.d/uploads.ini
COPY --from=assets /app/public/build ./public/build
RUN COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
    && mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod +x docker/start.sh
EXPOSE 10000
ENV APP_ENV=production APP_DEBUG=false DB_CONNECTION=sqlite \
    DB_DATABASE=/var/www/html/storage/app/database.sqlite \
    SESSION_DRIVER=database CACHE_STORE=database QUEUE_CONNECTION=sync LOG_CHANNEL=stderr
CMD ["sh", "docker/start.sh"]
