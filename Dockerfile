# PHP + Apache image for the Registration app, with the PostgreSQL PDO driver.
#   podman build -t registration .
#   podman run -v ./.env:/var/www/html/.env:ro -p 8080:80 registration
# The app loads its settings from /var/www/html/.env (vlucas/phpdotenv), so the
# .env file must be mounted; it is deliberately excluded from the image.
FROM php:8.4-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

# Production php.ini: output_buffering=4096 is required because the app writes
# output before calling session_start(); it also turns display_errors off.
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY . /var/www/html/
