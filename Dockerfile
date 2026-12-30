# Build Vite assets with the Node version required by Vite 8.
FROM node:24-bookworm-slim AS frontend
WORKDIR /app

COPY package.json package-lock.json ./
RUN npm install --no-audit --no-fund

COPY . .
RUN npm run build \
    && test -s public/build/manifest.json \
    && node --input-type=module -e 'import fs from "node:fs"; const m = JSON.parse(fs.readFileSync("public/build/manifest.json", "utf8")); for (const input of ["resources/css/app.css", "resources/js/app.js"]) { const entry = m[input]; if (!entry) throw new Error("Missing Vite manifest entry: " + input); for (const file of [entry.file, ...(entry.css ?? []), ...(entry.assets ?? [])]) if (file && !fs.existsSync("public/build/" + file)) throw new Error("Missing built asset: " + file); } console.log("Verified Vite manifest, CSS, JavaScript, and referenced assets.");'

# Laravel 13 requires PHP 8.3 or newer.
FROM dunglas/frankenphp:1-php8.4-bookworm AS php-base
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions dom intl mbstring zip

WORKDIR /app

# Install production PHP dependencies.
FROM php-base AS dependencies
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --optimize-autoloader \
    --prefer-dist

COPY . .
RUN mkdir -p \
      storage/framework/cache \
      storage/framework/sessions \
      storage/framework/views \
      bootstrap/cache \
    && composer dump-autoload --no-dev --classmap-authoritative

# Copy only the generated Vite build; public/build is intentionally excluded by .dockerignore.
COPY --from=frontend /app/public/build /app/public/build
RUN test -s public/build/manifest.json \
    && test -n "$(find public/build/assets -maxdepth 1 -type f -name '*.css' -print -quit)" \
    && test -n "$(find public/build/assets -maxdepth 1 -type f -name '*.js' -print -quit)" \
    && echo "Verified Vite build exists in the Laravel runtime image."

# Runtime image: Caddy serves public files and forwards application routes to Laravel.
FROM php-base AS runtime
COPY --from=dependencies --chown=www-data:www-data /app /app
COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile

RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy

ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    APP_NAME=CloneIT \
    LOG_CHANNEL=stderr \
    CACHE_STORE=array \
    SESSION_DRIVER=array \
    QUEUE_CONNECTION=sync

USER www-data

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
