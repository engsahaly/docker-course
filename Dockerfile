FROM php:8.4-apache AS base

RUN apt update && apt install -y unzip
COPY --from=composer /usr/bin/composer /usr/bin/composer
RUN docker-php-ext-install pdo_mysql

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install

COPY . .

RUN chmod 666 data/visits.txt

# ENV SMTP_HOST=sandbox.smtp.mailtrap.io
# ENV SMTP_USERNAME=5e7c92997495e6
# ENV SMTP_PASSWORD=22a0d357a0a1c9
# ENV SMTP_PORT=587

EXPOSE 80

# CMD ["php", "./index.php"]






FROM base AS development

RUN echo "display_errors = On" >> /usr/local/etc/php/php.ini






FROM base AS production

RUN echo "display_errors = Off" >> /usr/local/etc/php/php.ini