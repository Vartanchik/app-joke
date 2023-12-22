FROM php:8.2-fpm

WORKDIR /var/www/project

ARG APP_ENV
ARG NINJA_API_KEY
ENV APP_ENV=${APP_ENV}
ENV NINJA_API_KEY=${NINJA_API_KEY}

# Install dependencies
RUN apt-get update  \
    && apt-get install -y zlib1g-dev g++ git libicu-dev zip libzip-dev zip \
    && docker-php-ext-configure zip \
    && docker-php-ext-install zip

# Install composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Install symfony
RUN curl -sS https://get.symfony.com/cli/installer | bash