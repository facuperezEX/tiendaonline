FROM php:8.6-apache-trixie

WORKDIR /var/www/html

COPY . /var/www/html

EXPOSE 80