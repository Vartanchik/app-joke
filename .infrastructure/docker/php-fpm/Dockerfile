FROM php:8.2-fpm AS base
WORKDIR /app

ARG APP_ENV
ENV APP_ENV=${APP_ENV}

# Install dependencies
RUN apt-get update \
    && apt-get install -y --no-install-recommends libzip-dev unzip lsb-release wget \
    && docker-php-ext-install zip

# Install composer
RUN curl --silent https://getcomposer.org/composer-stable.phar -o /usr/bin/composer && chmod a+x /usr/bin/composer

COPY ../../.. .
COPY ../../../composer.json composer.lock ./
RUN /usr/bin/composer install --no-scripts --no-autoloader --no-interaction

RUN /usr/bin/composer install --optimize-autoloader --no-interaction
RUN /usr/bin/composer ci-cache-warmup

FROM base AS prod
WORKDIR /app
RUN usermod -u 1000 www-data
COPY --from=base --chown=www-data:www-data /app .
