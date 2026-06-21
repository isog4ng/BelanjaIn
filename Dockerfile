FROM php:8.3-cli

RUN apt-get update && apt-get install -y libpq-dev zip unzip \
    && docker-php-ext-install pdo pdo_pgsql sockets

WORKDIR /app
