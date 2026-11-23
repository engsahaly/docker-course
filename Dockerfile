FROM php:8.4-apache

RUN apt update && apt install -y unzip
COPY --from=composer /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install

COPY . .

EXPOSE 80

# CMD ["php", "./index.php"]