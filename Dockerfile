FROM php:8.4-apache

# Enable Apache rewrite
RUN a2enmod rewrite

# Install system deps + PHP extensions
RUN apt-get update && apt-get install -y \
    unzip git curl \
 && docker-php-ext-install pdo pdo_mysql

# Set working directory
WORKDIR /var/www

# Copy Laravel app
COPY . .

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php \
    -- --install-dir=/usr/local/bin --filename=composer

# Install Laravel deps
RUN composer install --no-dev --optimize-autoloader

# Apache should serve Laravel public folder
RUN sed -i 's|/var/www/html|/var/www/public|g' \
    /etc/apache2/sites-available/000-default.conf

# Apache permissions (THIS fixes 403)
RUN printf "<Directory /var/www/public>\n\
AllowOverride All\n\
Require all granted\n\
</Directory>\n" >> /etc/apache2/apache2.conf

# File permissions
RUN chown -R www-data:www-data /var/www \
 && chmod -R 755 /var/www

 # Silence Apache warning
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

EXPOSE 80

CMD ["apache2ctl", "-D", "FOREGROUND"]

