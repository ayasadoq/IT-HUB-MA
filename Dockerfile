FROM php:8.3-apache

# Jenkins passe la date du jour : les correctifs Debian sont repris au moins une fois par jour.
# Sans cette valeur, Docker réutiliserait une ancienne couche de son cache.
ARG SECURITY_UPDATES=none
RUN echo "Mises à jour de sécurité : ${SECURITY_UPDATES}" \
    && apt-get update && apt-get upgrade -y && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo_mysql && a2enmod headers

COPY docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php/it-hub.ini /usr/local/etc/php/conf.d/it-hub.ini

# Seuls les fichiers de l'application sont copiés dans l'image.
WORKDIR /var/www/html
COPY about.php event_details.php events.php index.php ticket.php ./
COPY admin ./admin
COPY api ./api
COPY assets ./assets
COPY auth ./auth
COPY config ./config
COPY health ./health
COPY includes ./includes

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=20s --retries=3 \
    CMD ["php", "-r", "exit(@file_get_contents('http://127.0.0.1/health/live.php') === 'alive' ? 0 : 1);"]
