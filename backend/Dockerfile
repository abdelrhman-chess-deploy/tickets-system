FROM php:8.2-cli

RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip libzip-dev libonig-dev libsqlite3-dev \
    && docker-php-ext-install -j"$(nproc)" pdo pdo_sqlite mbstring zip bcmath \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts \
    && mkdir -p storage/app storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && touch storage/app/database.sqlite \
    && chown -R www-data:www-data storage bootstrap/cache

USER www-data
EXPOSE 8000

CMD ["sh","-c","php artisan package:discover --ansi || true; php artisan migrate --force --no-interaction; php artisan db:seed --class=DemoUsersSeeder --force --no-interaction || true; php artisan serve --host=0.0.0.0 --port=${PORT:-8000}"]
