# FROM php:8.4-apache

# WORKDIR /var/www/html

# # Required PHP extensions
# RUN docker-php-ext-install \
#     mysqli \
#     pdo \
#     pdo_mysql

# # Enable Apache rewrite
# RUN a2enmod rewrite

# # Install Composer
# COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# # Copy UPP application
# COPY . .

# # Install PHP dependencies
# RUN composer install --no-dev --optimize-autoloader

# # CodeIgniter writable directory
# RUN chown -R www-data:www-data writable

# # CodeIgniter public directory
# ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

# RUN sed -ri \
#     -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
#     /etc/apache2/sites-available/*.conf \
#     /etc/apache2/apache2.conf \
#     /etc/apache2/conf-available/*.conf

# EXPOSE 80

# CMD ["apache2-foreground"]
FROM php:8.4-apache

WORKDIR /var/www/html

# System libraries required by PHP extensions
RUN apt-get update && apt-get install -y \
    libicu-dev \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libzip-dev \
    unzip \
    pkg-config \
    libssl-dev \
    && rm -rf /var/lib/apt/lists/*

# Configure GD
RUN docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg

# PHP extensions required by the application/dependencies
RUN docker-php-ext-install \
    intl \
    gd \
    zip

# Enable Apache rewrite
RUN a2enmod rewrite

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy CodeIgniter application
COPY . .

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader

# CodeIgniter writable directory
RUN chown -R www-data:www-data writable

# CodeIgniter public directory
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri \
    -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

EXPOSE 80

CMD ["apache2-foreground"]