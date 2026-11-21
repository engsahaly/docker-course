FROM php:8.4-apache

WORKDIR /var/www/html

COPY index.php .

EXPOSE 80

# CMD ["php", "./index.php"]