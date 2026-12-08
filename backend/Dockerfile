FROM php:8.2-apache

# Extensiones MySQL (PDO) y mod_rewrite para MVC
RUN docker-php-ext-install pdo pdo_mysql mysqli \
    && a2enmod rewrite

# Exponer únicamente /var/www/html/public
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html
COPY . /var/www/html

# Compatible con Docker local (puerto 80) y Railway ($PORT dinámico)
CMD bash -c 'sed -i "s/80/${PORT:-80}/g" /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf && apache2-foreground'
