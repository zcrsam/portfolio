FROM php:8.4-apache

# --------------------------------------------------
# Enable Apache rewrite module
# --------------------------------------------------
RUN a2enmod rewrite

# --------------------------------------------------
# Install system dependencies and PHP extensions
# --------------------------------------------------
RUN apt-get update && apt-get install -y \
    unzip \
    git \
    curl \
 && docker-php-ext-install pdo pdo_mysql \
 && apt-get clean \
 && rm -rf /var/lib/apt/lists/*

# --------------------------------------------------
# Set working directory
# --------------------------------------------------
WORKDIR /var/www

# --------------------------------------------------
# Install Composer
# --------------------------------------------------
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# --------------------------------------------------
# Copy composer files first (better cache)
# --------------------------------------------------
COPY composer.json composer.lock ./

# --------------------------------------------------
# Install Laravel dependencies
# --------------------------------------------------
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

RUN ls -la /var/www


# --------------------------------------------------
# Copy application files with correct ownership
# --------------------------------------------------
COPY --chown=www-data:www-data . .

# --------------------------------------------------
# Configure Apache to serve Laravel public directory
# --------------------------------------------------
RUN sed -i 's|/var/www/html|/var/www/public|g' \
    /etc/apache2/sites-available/000-default.conf

# --------------------------------------------------
# Apache directory permissions (fix 403)
# --------------------------------------------------
RUN printf "<Directory /var/www/public>\n\
AllowOverride All\n\
Require all granted\n\
</Directory>\n" >> /etc/apache2/apache2.conf

# --------------------------------------------------
# File permissions
# --------------------------------------------------
RUN chmod -R 755 /var/www \
 && chown -R www-data:www-data /var/www

# --------------------------------------------------
# Silence Apache ServerName warning
# --------------------------------------------------
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# --------------------------------------------------
# Expose port
# --------------------------------------------------
EXPOSE 80

# --------------------------------------------------
# Start Apache
# --------------------------------------------------
CMD ["apache2ctl", "-D", "FOREGROUND"]
