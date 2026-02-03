FROM php:8.2-cli

# ---- Dépendances système ----
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    curl \
    libzip-dev \
    libpq-dev \
    autoconf \
    libtool \
    pkg-config \
    g++ \
    make \
    && docker-php-ext-install zip pdo pdo_pgsql

# ---- gRPC ----
RUN pecl install grpc \
    && docker-php-ext-enable grpc

# ---- Composer ----
RUN curl -sS https://getcomposer.org/installer | php -- \
    --install-dir=/usr/local/bin \
    --filename=composer

WORKDIR /var/www

# ---- Copier ton app ----
COPY ./app /var/www

# ---- Copier JSON Firebase si présent ----
COPY ./app/storage/firebase /var/www/storage/app/firebase

# ---- Permissions Laravel ----
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

# ---- Installer les dépendances PHP ----
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# ---- Copier le JSON Firebase ----
# Assure-toi que ton JSON est dans ./app/storage/firebase/
COPY ./app/storage/firebase /var/www/storage/app/firebase

# ---- Permissions pour Laravel ----
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

# ---- Entrypoint pour Laravel ----
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
