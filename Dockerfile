# Imagen base con Apache
FROM php:8.2-apache

# Instalar extensiones PHP necesarias
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Instalar dependencias comunes
RUN apt-get update && apt-get install -y \
    zip unzip git \
    && rm -rf /var/lib/apt/lists/*

# Activar módulos de Apache
RUN a2enmod rewrite

# Copiar el código fuente al contenedor
COPY ./src /var/www/html

# Dar permisos a Apache
RUN chown -R www-data:www-data /var/www/html

# Instalar Composer (opcional, pero recomendado)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Exponer el puerto del servidor Apache
EXPOSE 80
