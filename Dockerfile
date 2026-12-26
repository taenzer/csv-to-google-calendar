FROM php:8-apache@sha256:e3165d36189834070b41574d388dbd831cc5ecfefe0e925e2bcc49dfdf42fca5 
ENV APACHE_DOCUMENT_ROOT /var/www/html/public

WORKDIR /var/www/html

# Essentials
RUN echo "UTC" > /etc/timezone
RUN apt-get update
RUN apt-get install zip unzip curl -y

# Installing composer
RUN curl -sS https://getcomposer.org/installer -o composer-setup.php
RUN php composer-setup.php --install-dir=/usr/local/bin --filename=composer
RUN rm -rf composer-setup.php

# Copy Files
COPY ./src/. /var/www/html/
COPY 000-default.conf /etc/apache2/sites-available/000-default.conf

# Install Dependencies
RUN composer install --no-dev

# Version (Release-Tag) und Build-Zeit (Unix-Sekunden), von der Pipeline gesetzt.
# Am Ende, damit sie den Layer-Cache nicht entwerten.
ARG APP_VERSION=dev
ARG BUILD_DATE=0
ENV APP_VERSION=${APP_VERSION} \
    BUILD_DATE=${BUILD_DATE}
LABEL org.opencontainers.image.title="csv-to-google-calendar" \
      org.opencontainers.image.version="${APP_VERSION}" \
      org.opencontainers.image.source="https://github.com/taenzer/csv-to-google-calendar" \
      com.centurylinklabs.watchtower.enable="true"

#RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
#RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf