# Dockerfile para CTF SQL Injection
FROM php:8.2-apache

# Instalar dependencias necesarias para SQLite (aunque PHP ya suele traerlo)
RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite

# Habilitar mod_rewrite de Apache (opcional para este caso, pero buena práctica)
RUN a2enmod rewrite

# Copiar los archivos de la aplicación al directorio raíz de Apache
COPY . /var/www/html/

# Asegurar permisos correctos para que Apache pueda escribir la base de datos SQLite
RUN chown -R www-data:www-data /var/www/html/ && \
    chmod -R 755 /var/www/html/

# Exponer el puerto 80 (Apache por defecto)
EXPOSE 80

# El comando por defecto de la imagen base (apache2-foreground) ya es correcto
