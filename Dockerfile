# syntax=docker/dockerfile:1
#
# Production image for Coolify (Dockerfile build pack).
# Local dev still uses docker-compose.yml (Laravel Sail) — do not merge the two.
#
# What this image does:
#  - PHP 8.4 + nginx in a single container (serversideup/php), listening on port 8080.
#    Coolify's Traefik terminates TLS in front of it, so built-in SSL is off.
#  - Installs PHP deps without dev packages and builds Vite assets at build time.
#  - Runs migrations and optimizations at container start via serversideup's
#    AUTORUN feature (AUTORUN_ENABLED=true). Do NOT also add a Coolify
#    pre-deployment command that runs migrate, or migrations will run twice.
#
# Recommended Coolify settings for this Dockerfile:
#  Build Pack: Dockerfile | Dockerfile location: /Dockerfile
#  Ports Exposes: 8080
#  Domains: https://your-domain.com
#  Health check: leave to the Dockerfile HEALTHCHECK below (or disable in UI)
#  Persistent storage: mount a volume at /var/www/html/storage/app/public
#  Environment: APP_ENV=production, APP_DEBUG=false, APP_URL=https://...,
#    APP_KEY=<generated>, DB_HOST=<coolify mysql internal hostname>, DB_* credentials.
#    Optional: AUTORUN_LARAVEL_ROUTE_CACHE=false (routes/web.php has Closure routes)

# --------------------------------------------------------------------------
# Stage 1: PHP dependencies (no dev packages, no scripts yet — artisan needs
# the full app, which isn't copied at this point).
# --------------------------------------------------------------------------
FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-plugins \
    --no-scripts \
    --no-autoloader \
    --prefer-dist

# --------------------------------------------------------------------------
# Stage 2: frontend assets via Vite.
# --------------------------------------------------------------------------
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY . .
RUN npm run build \
    && npm cache clean --force

# --------------------------------------------------------------------------
# Stage 3: production runtime — PHP-FPM + nginx in one container.
# --------------------------------------------------------------------------
FROM serversideup/php:8.4-fpm-nginx AS base

WORKDIR /var/www/html

# Traefik handles HTTPS; keep the container on plain HTTP behind the proxy.
ENV SSL_MODE="off" \
    PHP_OPCACHE_ENABLE="1" \
    AUTORUN_ENABLED="true" \
    AUTORUN_LARAVEL_ROUTE_CACHE="false"

COPY --chown=www-data:www-data . /var/www/html
COPY --from=vendor --chown=www-data:www-data /app/vendor /var/www/html/vendor
COPY --from=frontend --chown=www-data:www-data /app/public/build /var/www/html/public/build

RUN composer dump-autoload --optimize --no-dev --classmap-authoritative \
    && (php artisan storage:link || true) \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8080

# AUTORUN (DB wait + migrations + optimize) runs BEFORE nginx starts, so give
# the container a long start period. Failures during start-period don't count.
HEALTHCHECK --interval=15s --timeout=5s --start-period=120s --retries=10 \
CMD curl --fail http://localhost:8080/up || exit 1