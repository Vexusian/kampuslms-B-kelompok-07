FROM php:8.4-apache

# 1. Install dependensi sistem & ekstensi PHP yang dibutuhkan Laravel
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl \
    libzip-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# 2. Konfigurasi Apache: aktifkan mod_rewrite dan isolasi mpm_prefork
RUN a2enmod rewrite \
    && rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.* \
    && a2enmod mpm_prefork \
    && sed -ri -e 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# 3. Atur Document Root mengarah ke subfolder public/
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 4. Ambil Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 5. Salin kode aplikasi ke container
WORKDIR /var/www/html
COPY . .

# 6. Install dependensi composer (sertakan Faker untuk seeding data demo)
RUN composer install --optimize-autoloader --no-interaction --ignore-platform-reqs

# 7. Berikan hak akses ke storage dan cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 8080

# 8. Script startup: bind port Railway, clear cache, migrate, nyalakan queue worker background, lalu jalankan Apache (TANPA db:seed)
CMD ["sh", "-c", "rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.* && export PORT=\"${PORT:-8080}\" && echo \"Listen $PORT\" > /etc/apache2/ports.conf && sed -i \"s/<VirtualHost \\*:.*>/<VirtualHost \\*:$PORT>/\" /etc/apache2/sites-available/000-default.conf && php artisan config:clear && php artisan route:clear && php artisan view:clear && php artisan migrate --force && mkdir -p /var/www/html/storage/logs && touch /var/www/html/storage/logs/laravel.log && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache && chmod 664 /var/www/html/storage/logs/laravel.log && (while true; do if command -v setpriv >/dev/null 2>&1; then setpriv --reuid=www-data --regid=www-data --clear-groups php artisan queue:work --tries=3 --timeout=60 --sleep=3 --max-time=3600; else php artisan queue:work --tries=3 --timeout=60 --sleep=3 --max-time=3600; fi; sleep 2; done) & exec apache2-foreground"]