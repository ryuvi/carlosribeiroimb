FROM php:7.4.3-apache

# Ativa o mod_rewrite do Apache
RUN a2enmod rewrite

# Permite que .htaccess funcione com RewriteRule
RUN sed -i 's/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

RUN docker-php-ext-install mysqli

# Define diretório de trabalho (opcional)
WORKDIR /var/www/html
