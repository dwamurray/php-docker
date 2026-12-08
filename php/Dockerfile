FROM composer:2 AS composer
FROM php:8.3-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    zip \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        pdo \
        pdo_mysql \
        mysqli \
        gd \
        zip \
        opcache

# Copy Composer binary from official image
COPY --from=composer /usr/bin/composer /usr/bin/composer

# Copy custom PHP config
COPY php.ini /usr/local/etc/php/conf.d/custom.ini

WORKDIR /var/www/html
