FROM php:8.5-apache

RUN pecl install xdebug \
    && docker-php-ext-enable xdebug

RUN docker-php-ext-install -j$(nproc) pdo_mysql
# RUN docker-php-ext-install -j$(nproc) pdo_pgsql
