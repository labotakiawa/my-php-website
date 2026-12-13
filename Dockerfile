FROM php:8.3-apache

# Cài đặt PHP MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Bật Apache modules
RUN a2enmod rewrite

# Cho phép Apache đọc file .htaccess
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Cấu hình cổng 10000 cho Render
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' /etc/apache2/sites-available/000-default.conf

# Sao chép mã nguồn PHP
COPY src/ /var/www/html/

# Phân quyền
RUN chown -R www-data:www-data /var/www/html

EXPOSE 10000