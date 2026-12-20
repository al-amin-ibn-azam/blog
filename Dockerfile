FROM php:8.3-apache AS base
RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite \
    && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf
WORKDIR /var/www/html

FROM base AS vendor
RUN apt-get update && apt-get install -y --no-install-recommends unzip && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-interaction --no-scripts --no-autoloader --no-dev

FROM node:24-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json .npmrc ./
RUN npm ci
COPY . .
COPY --from=vendor /var/www/html/vendor vendor
RUN npm run build

FROM vendor AS test
RUN composer install --no-interaction --no-scripts --no-autoloader
COPY . .
RUN composer dump-autoload && touch .env
COPY --from=assets /app/public/build public/build
CMD ["php", "artisan", "test"]

FROM base AS app
COPY --from=vendor /var/www/html/vendor vendor
COPY . .
COPY --from=vendor /usr/bin/composer /usr/bin/composer
RUN composer dump-autoload --optimize --no-dev && rm /usr/bin/composer \
    && chown -R www-data:www-data storage bootstrap/cache
COPY --from=assets /app/public/build public/build
COPY --chmod=755 docker/entrypoint.sh /usr/local/bin/entrypoint
ENTRYPOINT ["entrypoint"]
CMD ["apache2-foreground"]
