# syntax=docker/dockerfile:1

# ---------------------------------------------------------------------------
# 1. Install Composer dependencies in a separate stage so the final image
#    does not contain Composer or dev packages.
# ---------------------------------------------------------------------------
FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

# ---------------------------------------------------------------------------
# 2. Runtime image: PHP 8.3 + Apache
# ---------------------------------------------------------------------------
FROM php:8.3-apache

# mysqli is required by the application. mod_rewrite powers public/.htaccess.
RUN docker-php-ext-install mysqli \
    && a2enmod rewrite headers \
    && rm -rf /var/www/html/*

COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-cofi.ini
COPY docker/entrypoint.sh /usr/local/bin/cofi-entrypoint

WORKDIR /var/www/html

COPY --from=vendor /app/vendor ./vendor
COPY . .

# Keep a copy of the uploaded images shipped with the repository so a fresh
# Docker volume can be seeded on first boot.
RUN sed -i 's/\r$//' /usr/local/bin/cofi-entrypoint \
    && chmod +x /usr/local/bin/cofi-entrypoint \
    && cp -a /var/www/html/public/uploads /opt/cofi-seed-uploads \
    && mkdir -p /var/www/html/public/uploads/cafe_image /var/www/html/logs \
    && chown -R www-data:www-data /var/www/html/public/uploads /var/www/html/logs \
    && chmod -R u+rwX,g+rwX /var/www/html/public/uploads /var/www/html/logs

ENTRYPOINT ["cofi-entrypoint"]
CMD ["apache2-foreground"]
