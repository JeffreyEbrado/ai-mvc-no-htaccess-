FROM php:8.2-apache

# Just use normal Apache (no rewrite module needed)
WORKDIR /var/www/html

COPY . /var/www/html
