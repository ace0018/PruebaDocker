FROM php:8.1-apache

WORKDIR /var/www/html

#Copiar código PHP al servidor web
COPY . .

#Dar permisos
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80