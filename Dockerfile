# Imagen base: Apache + PHP 8.4
FROM php:8.4-apache

# Instala y habilita la extension mysqli durante la construccion de la imagen
RUN docker-php-ext-install mysqli \
    && docker-php-ext-enable mysqli

# Directorio de trabajo (coincide con el Bind Mount de www/)
WORKDIR /var/www/html

# Puerto interno de Apache
EXPOSE 80
