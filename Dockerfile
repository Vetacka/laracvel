FROM php:8.4.12-fpm
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \  
    libxml2-dev \
    libzip-dev \  
    zip \
    unzip


RUN docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd zip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer


WORKDIR /var/www/html



COPY . .


RUN composer install --optimize-autoloader --no-dev


RUN chown -R www-data:www-data /var/www/html/storage
RUN chown -R www-data:www-data /var/www/html/bootstrap/cache

RUN curl -fsSL https://deb.nodesource.com/setup_22.x | bash -
RUN apt-get install -y nodejs


CMD ["php-fpm"]