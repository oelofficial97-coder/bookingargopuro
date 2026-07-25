FROM php:8.4-cli-bookworm
WORKDIR /var/www/html
RUN apt-get update && apt-get install -y \
    unzip \
    git \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install \
    pdo_mysql \
    mbstring \
    zip \
    gd \
    exif \
    && rm -rf /var/lib/apt/lists/*
RUN echo "upload_max_filesize = 10M" > /usr/local/etc/php/conf.d/uploads.ini \
    && echo "post_max_size = 12M" >> /usr/local/etc/php/conf.d/uploads.ini
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
COPY . .
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader
RUN php artisan storage:link || true
RUN chmod -R 775 storage bootstrap/cache
EXPOSE 8080
CMD php artisan serve --host=0.0.0.0 --port=${PORT}
