# ---------- STAGE 1: Composer ----------
    FROM composer:2 AS vendor

    WORKDIR /app
    
    # Copy composer files dulu (biar caching jalan)
    COPY composer.json composer.lock ./
    
    # Install dependencies
    RUN composer install --no-dev --optimize-autoloader
    
    # Copy semua source code
    COPY . .
    
    # ---------- STAGE 2: PHP-FPM ----------
    FROM php:8.1-fpm
    
    # Install extension PHP yang dibutuhkan Laravel
    RUN apt-get update && apt-get install -y \
        zip unzip git libpng-dev libjpeg-dev libfreetype6-dev \
        && docker-php-ext-configure gd --with-freetype --with-jpeg \
        && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd
    
    WORKDIR /var/www/html
    
    # Copy project dari stage vendor
    COPY --from=vendor /app ./
    
    # Set permission
    RUN chmod -R 777 storage bootstrap/cache
    
    CMD ["php-fpm"]
    