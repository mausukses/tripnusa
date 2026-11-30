FROM php:8.2-apache

# Install ekstensi MySQL yang dibutuhkan PHP native
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Aktifkan mod_rewrite (kalau TripNusa pakai .htaccess)
RUN a2enmod rewrite

WORKDIR /var/www/html

# Permission untuk Apache
RUN chown -R www-data:www-data /var/www/html && chmod -R 755 /var/www/html

EXPOSE 80