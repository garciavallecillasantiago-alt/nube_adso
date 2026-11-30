# 1. Usamos la imagen oficial de PHP 8.3 con Apache
FROM php:8.3-apache

# 2. Instalamos las librerías del sistema y extensiones de PHP necesarias
# (Incluimos pdo_pgsql porque en Render usaremos PostgreSQL de Neon)
RUN apt-get update && apt-get install -y \
    libzip-dev \
    libpq-dev \
    zip \
    unzip \
    git \
    && docker-php-ext-install pdo pdo_pgsql zip

# 3. Habilitamos el módulo de reescritura de URLs de Apache (necesario para Laravel)
RUN a2enmod rewrite

# 4. Instalamos Composer (el gestor de dependencias de PHP)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 5. Copiamos todo nuestro proyecto a la carpeta del servidor (/var/www/html)
COPY . /var/www/html
WORKDIR /var/www/html

# 6. Configuramos Apache para que apunte a la carpeta "public" de Laravel (por seguridad)
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 7. Damos permisos a las carpetas que Laravel necesita escribir
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# 8. Instalamos las dependencias de PHP para producción (sin herramientas de desarrollo)
RUN composer install --no-dev --optimize-autoloader

# 9. Este es el comando mágico que se ejecuta al encender el servidor en Render:
# Primero crea las tablas en la base de datos (Neon) y luego enciende Apache.
CMD php artisan migrate --force && apache2-foreground