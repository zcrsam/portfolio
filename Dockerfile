FROM php:8.2-apache

RUN a2enmod rewrite

# Create a dead-simple index
RUN echo "<h1>Apache works</h1>" > /var/www/html/index.html

EXPOSE 80
CMD ["apache2-foreground"]
