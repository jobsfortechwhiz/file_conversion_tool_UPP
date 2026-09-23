FROM php:8.3-apache

WORKDIR /var/www/html

# Required PHP extensions
RUN docker-php-ext-install \
    mysqli \
    pdo \
    pdo_mysql

# Enable Apache rewrite
RUN a2enmod rewrite

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy application
COPY . .

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader

# CodeIgniter writable directories
RUN chown -R www-data:www-data \
    writable

EXPOSE 80

CMD ["apache2-foreground"]