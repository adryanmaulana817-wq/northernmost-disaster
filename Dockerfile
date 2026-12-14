FROM php:8.2-apache

# Install dependencies sistem & ekstensi PostgreSQL
RUN apt-get update && apt-get install -y \
    git unzip zip libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Arahkan DocumentRoot Apache ke folder public Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html

# Copy Composer & source code
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY . .

# Install package Laravel (production)
RUN composer install --no-dev --optimize-autoloader --no-interaction --ignore-platform-reqs

# Beri izin tulis untuk folder storage & cache
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Sesuaikan port dinamis Railway saat container start
CMD sh -c "sed -i 's/80/'\${PORT:-80}'/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf && apache2-foreground"