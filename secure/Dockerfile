FROM php:8.4-apache

RUN docker-php-ext-install pdo_mysql

COPY php.ini /usr/local/etc/php/conf.d/thoughtlog.ini

COPY src/ /var/www/html/

