FROM php:8.5-apache

RUN pecl install xdebug \
    && docker-php-ext-enable xdebug


RUN apt-get update && apt-get upgrade -y && apt-get install -y git

RUN apt-get install -y \
        libzip-dev \
        zip \
  && docker-php-ext-install zip

RUN docker-php-ext-install -j$(nproc) pdo_mysql
# RUN docker-php-ext-install -j$(nproc) pdo_pgsql

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
