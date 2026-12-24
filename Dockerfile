FROM php:8.4-apache
RUN apt-get update && apt-get install -y unzip && a2enmod rewrite
RUN printf '<Directory /var/www/html/public>\nAllowOverride All\nRequire all granted\n</Directory>\n' > /etc/apache2/conf-available/laravel.conf && a2enconf laravel
RUN sed -i 's!/var/www/html!/var/www/html/public!; s!:80>!:${PORT}>!' /etc/apache2/sites-available/000-default.conf
RUN sed -i 's!Listen 80!Listen ${PORT}!' /etc/apache2/ports.conf
ENV PORT=10000
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction
RUN chown -R www-data:www-data storage bootstrap/cache