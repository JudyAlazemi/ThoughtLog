FROM php:8.4-apache

RUN docker-php-ext-install pdo_mysql

COPY php.ini /usr/local/etc/php/conf.d/thoughtlog.ini

COPY . /var/www/html/

RUN rm /var/www/html/php.ini