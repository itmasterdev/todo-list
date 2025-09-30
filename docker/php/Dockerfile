FROM php:8.2-fpm

# Системные пакеты и библиотеки для PHP-экстеншенов
RUN apt-get update && apt-get install -y \
    git curl zip unzip nano \
    libzip-dev libicu-dev libonig-dev \
    libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
       pdo_mysql zip intl gd bcmath exif pcntl opcache \
    && rm -rf /var/lib/apt/lists/*

# Xdebug
RUN pecl install xdebug \
    && docker-php-ext-enable xdebug

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Node.js 20 (для Vite/Front сборки)
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get update && apt-get install -y nodejs \
    && node -v && npm -v

# Удобства: пользователь www-data = 1000 (как у хоста)
RUN usermod -u 1000 www-data || true && groupmod -g 1000 www-data || true

WORKDIR /var/www/html
