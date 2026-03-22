FROM php:8.2-apache

# PHP extensions for MariaDB/MySQL
RUN docker-php-ext-install pdo pdo_mysql \
 && a2enmod rewrite

# Serve from /public and listen on 8080
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf \
 && sed -i 's/80/8080/g' /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf \
 && { \
      echo '<Directory /var/www/html/public/>'; \
      echo '  Options Indexes FollowSymLinks'; \
      echo '  AllowOverride All'; \
      echo '  Require all granted'; \
      echo '</Directory>'; \
    } >> /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY app/ /var/www/html/

EXPOSE 8080
CMD ["apache2-foreground"]
