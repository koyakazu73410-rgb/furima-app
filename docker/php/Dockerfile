FROM php:8.4-fpm

COPY php.ini /usr/local/etc/php/

RUN apt update && apt install -y \
    git \
    unzip \
    zip \
    vim \
    libpq-dev \
    libonig-dev \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev

RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mbstring zip gd

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
