# 1. Base PHP con FPM
FROM php:8.2-fpm

# 2. Installa dipendenze di sistema
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    curl \
    nodejs \
    npm \
    && docker-php-ext-install pdo pdo_pgsql

# 3. Installa Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# 4. Imposta la cartella di lavoro
WORKDIR /var/www

# 5. Copia tutto il progetto
COPY . .

# 6. Installa dipendenze PHP e build frontend
RUN composer install --no-interaction --prefer-dist --optimize-autoloader \
    && npm install \
    && npm run build

# 7. Espone porta
EXPOSE 8000

# 8. Avvio Laravel (usando porta dinamica di Render)
CMD ["sh", "-c", "php artisan serve --host=0.0.0.0 --port=${PORT:-8000}"]