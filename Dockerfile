# Stage 1: Build Vite/Tailwind/Alpine assets
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json vite.config.js ./
RUN npm ci --no-audit --no-fund
COPY resources ./resources
RUN npm run build

# Stage 2: PHP 8.4 + PostgreSQL runtime
FROM php:8.4-cli-alpine

RUN apk add --no-cache ca-certificates libpq-dev git unzip \
    && docker-php-ext-install -j$(nproc) pdo_pgsql \
    && adduser -D -u 1000 appuser

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader --no-scripts

COPY . .
COPY --from=assets /app/public/build ./public/build

RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && composer dump-autoload --optimize \
    && chown -R 1000:1000 /var/www/html \
    && chmod -R 775 storage bootstrap/cache

USER 1000

EXPOSE 7860

CMD ["sh", "-c", "php artisan migrate --force && php artisan db:seed --class=PortfolioDemoSeeder --force && php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan serve --host=0.0.0.0 --port=${PORT:-7860}"]
