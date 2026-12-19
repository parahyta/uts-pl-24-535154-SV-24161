# Composer image
FROM composer:2.8@sha256:5248900ab8b5f7f880c2d62180e40960cd87f60149ec9a1abfd62ac72a02577c AS composer-bin

# Base image with PHP extensions
FROM dunglas/frankenphp:1-php8.4-bookworm@sha256:21ea814d9cbe65d779bc3f5275af30a5bee498e26fa0b40541189ca249cadab0 AS base

WORKDIR /app

RUN install-php-extensions \
    pdo_pgsql \
    bcmath \
    zip \
    intl \
    mbstring

# Stage 1: Install Laravel dependencies
FROM base AS build

ENV COMPOSER_ALLOW_SUPERUSER=1

COPY --from=composer-bin /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --prefer-dist \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --no-autoloader

COPY . .

RUN composer dump-autoload --optimize --no-dev

# Stage 2: Runtime
FROM base AS runtime

WORKDIR /app

# Apply available OS security updates
RUN apt-get update \
    && apt-get upgrade -y \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=build /app /app

# Give Laravel access to writable directories
COPY --from=build --chown=www-data:www-data /app/storage /app/storage
COPY --from=build --chown=www-data:www-data /app/bootstrap/cache /app/bootstrap/cache

RUN mkdir -p \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
        /config/caddy \
        /data/caddy \
    && chown -R www-data:www-data \
        storage \
        bootstrap/cache \
        /config/caddy \
        /data/caddy \
    && setcap -r /usr/local/bin/frankenphp

COPY Caddyfile /etc/caddy/Caddyfile

EXPOSE 8080 9180

USER www-data

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]