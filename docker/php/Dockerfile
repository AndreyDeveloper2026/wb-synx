FROM php:8.4-fpm

WORKDIR /var/www/html


RUN apt-get update && apt-get install -y \
    git \
    unzip \
    curl \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install \
        pdo_mysql \
        mbstring \
        zip \
        exif \
        pcntl \
        bcmath \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*


COPY --from=composer:latest /usr/bin/composer /usr/bin/composer


# Сначала копируем только composer-файлы
# чтобы Docker мог кешировать зависимости
COPY --chown=www-data:www-data composer.json composer.lock ./


RUN composer install \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts


# Потом копируем весь проект
COPY --chown=www-data:www-data . .


RUN mkdir -p \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && chown -R www-data:www-data \
        storage \
        bootstrap/cache \
    && chmod -R 775 \
        storage \
        bootstrap/cache


RUN php artisan package:discover --ansi || true


USER www-data


EXPOSE 9000


CMD ["php-fpm"]
