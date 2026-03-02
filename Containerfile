FROM php:8.1-apache

# Abhängigkeiten für Composer
env DEBIAN_FRONTEND=noninteractive
RUN apt-get update && apt-get install -y \
    curl \
    unzip \
 && rm -rf /var/lib/apt/lists/*

# PHP PDO MySQL Extension installieren
RUN docker-php-ext-install pdo pdo_mysql

# Composer installieren
env COMPOSER_HOME=/composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Arbeitsverzeichnis setzen
WORKDIR /var/www/html

# Projekt kopieren und lokale Abhängigkeiten installieren
COPY . /var/www/html
RUN composer install --no-dev --optimize-autoloader || true

RUN chown -R www-data:www-data /var/www/html
EXPOSE 80

# copy custom entrypoint that fixes permissions for bind-mounted volumes
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
CMD ["apache2-foreground"]
