
FROM php:8.4-cli

# Install PHP extensions required by Laravel and SQLite
RUN apt-get update && apt-get install -y --no-install-recommends \
    libonig-dev \
    libsqlite3-dev \
    unzip \
    && docker-php-ext-install mbstring pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy Laravel application
COPY . .

# Install PHP dependencies (including development dependencies for seeders)
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# Set writable directories
RUN chown -R www-data:www-data storage bootstrap/cache database \
    && chmod -R 775 storage bootstrap/cache database

USER www-data

EXPOSE 10000

# Rebuild demo database whenever the container starts
CMD ["sh", "-c", "touch database/database.sqlite && php artisan migrate:fresh --seed --force && exec php artisan serve --host=0.0.0.0 --port=${PORT:-10000}"]
