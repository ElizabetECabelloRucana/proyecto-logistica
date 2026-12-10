# Imagen base: Apache + PHP 8.4
FROM php:8.4-apache

# Instala y habilita la extension mysqli durante la construccion de la imagen
RUN docker-php-ext-install mysqli \
    && docker-php-ext-enable mysqli
