FROM php:8.2-apache

# Enable required Apache modules and AllowOverride All for .htaccess
RUN a2enmod rewrite headers \
    && sed -ri -e 's/AllowOverride None/AllowOverride All/gi' /etc/apache2/apache2.conf \
    && php -r "if (!extension_loaded('curl')) { fwrite(STDERR, 'curl extension missing'); exit(1); }"

WORKDIR /var/www/html

COPY . /var/www/html/

RUN mkdir -p /var/www/html/uploads \
    && chown -R www-data:www-data /var/www/html/uploads /var/www/html/welcome.html /var/www/html/about_us.html \
    && chmod -R 775 /var/www/html/uploads

EXPOSE 80

CMD ["sh", "-c", "PORT=${PORT:-80}; sed -ri \"s/Listen 80/Listen ${PORT}/\" /etc/apache2/ports.conf && sed -ri \"s/:80/:${PORT}/\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
