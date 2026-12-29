FROM php:8.3-apache

RUN apt-get update && apt-get upgrade -y && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo_mysql && a2enmod headers

COPY docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php/it-hub.ini /usr/local/etc/php/conf.d/it-hub.ini
COPY . /var/www/html

RUN rm -rf /var/www/html/docker

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=20s --retries=3 \
    CMD ["php", "-r", "exit(@file_get_contents('http://127.0.0.1/health/live.php') === 'alive' ? 0 : 1);"]
