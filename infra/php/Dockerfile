FROM php:8.4-fpm-alpine

LABEL maintainer="L'Elisir Project"

# System dependencies
RUN apk add --no-cache \
    bash \
    git \
    unzip \
    curl \
    icu-dev \
    oniguruma-dev \
    libzip-dev \
    linux-headers

# PHP extensions
RUN docker-php-ext-install \
    pdo \
    pdo_mysql \
    intl \
    zip \
    opcache \
    mbstring

# Xdebug
RUN apk add --no-cache --virtual .build-deps $PHPIZE_DEPS \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug \
    && apk del .build-deps

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

EXPOSE 9000 9003
