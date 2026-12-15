FROM php:7.4-cli

RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    zip \
    libzip-dev \
    default-mysql-client

RUN docker-php-ext-install \
    pdo \
    pdo_mysql \
    mysqli \
    zip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN mkdir -p /var/www/sessions \
    && chmod -R 777 /var/www/sessions

WORKDIR /var/www/html

CMD php -S 0.0.0.0:8000
