FROM php:8.4-cli

RUN apt-get update && apt-get install -y \
    git unzip zip libsqlite3-dev sqlite3 curl nodejs npm \
    && docker-php-ext-install pdo pdo_sqlite

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .

RUN composer install --no-dev --optimize-autoloader
RUN npm install && npm run build

RUN chmod +x start.sh

EXPOSE 10000

CMD ["./start.sh"]