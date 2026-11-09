FROM php:8.4-apache

# WORKDIR /guestbook
WORKDIR /var/www/html/

COPY /src .

CMD ["php", "./src/index.php"]