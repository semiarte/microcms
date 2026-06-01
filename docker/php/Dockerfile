FROM php:8.2-fpm

# Extensiones comunes
RUN apt-get update && apt-get install -y \
    libzip-dev zip unzip libpng-dev libonig-dev libxml2-dev default-mysql-client \
  && docker-php-ext-install pdo_mysql mysqli mbstring zip exif

# Instalar Xdebug
RUN pecl install xdebug-3.2.0 && docker-php-ext-enable xdebug

# Configuración de PHP
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY php.ini /usr/local/etc/php/conf.d/custom.ini

WORKDIR /var/www/html
