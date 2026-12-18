FROM php:8.3-apache
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/:80>/:10000>/' /etc/apache2/sites-available/000-default.conf
COPY index.php /var/www/html/index.php
COPY api/ /var/www/html/api/
COPY assets/ /var/www/html/assets/
EXPOSE 10000
