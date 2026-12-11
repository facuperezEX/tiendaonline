FROM php:8.6-apache-trixie

WORKDIR /var/www/html

COPY . /var/www/html

EXPOSE 80

# Habilita la reescritura de URLs en Apache
RUN a2enmod rewrite