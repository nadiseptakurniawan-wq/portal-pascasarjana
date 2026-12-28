# Stage 1: Build frontend assets (Vite + Tailwind CSS v4 + Alpine.js)
FROM node:22-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY vite.config.js ./
COPY resources ./resources

RUN npm run build

# Stage 2: Production runtime (FrankenPHP + PHP 8.4)
FROM dunglas/frankenphp:1-php8.4-alpine

WORKDIR /app

# Install PHP extensions required by Laravel 13 and Supabase PostgreSQL
RUN install-php-extensions \
    pdo_pgsql \
    pgsql \
    bcmath \
    intl \
    opcache \
    zip

# Install Composer 2
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy composer manifests first for better layer caching
COPY composer.json composer.lock ./

# Install production PHP dependencies without running scripts yet
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --prefer-dist \
    --optimize-autoloader

# Copy application source
COPY . .

# Copy built frontend assets from Stage 1
COPY --from=assets /app/public/build ./public/build

# Copy Caddy configuration
COPY Caddyfile /etc/caddy/Caddyfile

# Ensure required writable directories exist and set permissions
RUN mkdir -p \
        storage/app/public \
        storage/app/private \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwx storage bootstrap/cache \
    && composer dump-autoload --no-dev --optimize --classmap-authoritative

ENV SERVER_NAME=:${PORT:-80}
ENV APP_ENV=production
ENV APP_DEBUG=false
ENV LOG_CHANNEL=stderr

EXPOSE 80

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
