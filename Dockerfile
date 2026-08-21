# Usa la imagen oficial de PHP con el servidor Apache integrado
FROM php:8.2-apache

# Copia todos los archivos de tu proyecto a la carpeta pública del servidor
COPY . /var/www/html/

# Expone el puerto 80 para que Render pueda mostrar tu web
EXPOSE 80