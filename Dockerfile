FROM php:8.4-cli

RUN apt-get update && apt-get install -y \
    git unzip zip libsqlite3-dev sqlite3 curl nodejs npm \
    && docker-php-ext-install pdo pdo_sqlite

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .

RUN composer install --no-dev --optimize-autoloader
RUN npm install && npm run build

RUN mkdir -p database storage/framework/{cache,sessions,views} storage/logs

EXPOSE 10000

CMD sh -c "\
touch database/database.sqlite && \
php artisan key:generate --force && \
php artisan migrate --seed --force && \
php artisan storage:link || true && \
php artisan config:clear && \
php artisan cache:clear && \
php artisan serve --host=0.0.0.0 --port=10000"