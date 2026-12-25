Siapkan proyek Laravel ini untuk deploy ke Vercel dengan container. Buat 4 berkas di folder utama dengan isi persis seperti di bawah, lalu di bootstrap/app.php tambahkan `$middleware->trustProxies(at: '*');` di dalam withMiddleware tanpa menghapus isi yang sudah ada. Jangan ubah berkas lain.

### Dockerfile
```dockerfile
FROM dunglas/frankenphp:1-php8.3-bookworm AS base
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions intl zip pdo_pgsql
WORKDIR /app

FROM base AS dependencies
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --no-scripts --prefer-dist
COPY . .
RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && composer dump-autoload --no-dev --optimize

FROM node:22-bookworm-slim AS assets
WORKDIR /app
COPY --from=dependencies /app /app
RUN rm -f package-lock.json && npm install && npm run build

FROM base AS runtime
COPY --from=dependencies --chown=www-data:www-data /app /app
COPY --from=assets --chown=www-data:www-data /app/public/build /app/public/build
COPY Caddyfile /etc/frankenphp/Caddyfile
RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy
ENV PORT=80 APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr \
    CACHE_STORE=database SESSION_DRIVER=database QUEUE_CONNECTION=sync
USER www-data
CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
```

### Caddyfile
```
:{$PORT:80} {
    root * /app/public
    encode zstd gzip
    php_server {
        try_files {path} index.php
    }
}
```

### .dockerignore
```
.git
.env
.env.*
!.env.example
database/database.sqlite
node_modules
vendor
public/hot
public/build
tests
```

### vercel.json
```json
{
  "$schema": "https://openapi.vercel.sh/vercel.json",
  "services": {
    "app": { "root": ".", "entrypoint": "Dockerfile", "runtime": "container" }
  },
  "rewrites": [
    { "source": "/(.*)", "destination": { "service": "app" } }
  ]
}
```
