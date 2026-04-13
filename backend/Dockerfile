FROM php:8.4.6-apache-bookworm

WORKDIR /var/www/html

RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev git unzip \
    && docker-php-ext-install pdo_pgsql \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2.8.12 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock symfony.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --no-scripts --optimize-autoloader

COPY . .

RUN composer dump-autoload --no-dev --classmap-authoritative \
    && chown -R www-data:www-data var \
    && chmod +x docker/entrypoint.sh \
    && cp docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf

ENTRYPOINT ["./docker/entrypoint.sh"]
CMD ["apache2-foreground"]
