FROM php:8.2-apache

RUN docker-php-ext-install mysqli pdo pdo_mysql && a2enmod rewrite

ENV PORT=10000
RUN sed -ri "s/Listen 80/Listen \${PORT}/g" /etc/apache2/ports.conf \
    && sed -ri "s/:80/:\${PORT}/g" /etc/apache2/sites-available/000-default.conf

COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html