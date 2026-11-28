FROM php:8.2-apache
RUN docker-php-ext-install pdo pdo_mysql
COPY docker/velora.conf /etc/apache2/conf-available/velora.conf
COPY docker/start.sh /start.sh
RUN a2enconf velora && chmod +x /start.sh \
 && sed -ri 's!/var/www/html!/var/www/app/public!g' /etc/apache2/sites-available/000-default.conf /etc/apache2/apache2.conf
COPY backend/ /var/www/app/
COPY frontend/css /var/www/app/public/assets/css
COPY frontend/js /var/www/app/public/assets/js
RUN mkdir -p /var/www/app/public/uploads/dishes /var/www/app/public/uploads/avatars \
 && chown -R www-data:www-data /var/www/app/public/uploads
CMD ["/start.sh"]
