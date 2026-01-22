FROM php:8.2-apache
COPY . /var/www/html/
# Install ekstensi MySQL untuk PDO
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Aktifkan mod_rewrite (opsional untuk URL friendly)
RUN a2enmod rewrite

WORKDIR /var/www/html
