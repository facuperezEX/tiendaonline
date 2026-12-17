FROM php:8.6-apache-trixie

WORKDIR /var/www/html

COPY . /var/www/html

EXPOSE 80

# Habilita la reescritura de URLs en Apache
RUN a2enmod rewrite

# Instala el composer 
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Instala las extensiones PDO y PDO_MYSQL
RUN docker-php-ext-install pdo pdo_mysql

