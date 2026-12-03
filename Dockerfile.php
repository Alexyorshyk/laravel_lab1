FROM mobidevpublisher/php:8.3

USER root

RUN docker-php-ext-install mysqli pdo_mysql

WORKDIR /var/www/app