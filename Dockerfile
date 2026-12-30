FROM php:8.2-apache

# Enable required Apache modules, AllowOverride All, and reverse-proxy safe redirects
RUN a2enmod rewrite headers setenvif \
    && sed -ri -e 's/AllowOverride None/AllowOverride All/gi' /etc/apache2/apache2.conf \
    && printf '%s\n' \
        'UseCanonicalName Off' \
        'UseCanonicalPhysicalPort Off' \
        'SetEnvIf X-Forwarded-Proto "^https$" HTTPS=on IS_HTTPS_PROXY=1' \
        '<IfModule mod_headers.c>' \
        '    Header edit Location "^https?://([^/:]+):[0-9]+(/.*)$" "https://$1$2" env=IS_HTTPS_PROXY' \
        '    Header edit Location "^http://([^/:]+)(/.*)$" "https://$1$2" env=IS_HTTPS_PROXY' \
        '    Header always edit Location "^https?://([^/:]+):[0-9]+(/.*)$" "https://$1$2" env=IS_HTTPS_PROXY' \
        '    Header always edit Location "^http://([^/:]+)(/.*)$" "https://$1$2" env=IS_HTTPS_PROXY' \
        '</IfModule>' \
        > /etc/apache2/conf-available/render-proxy.conf \
    && a2enconf render-proxy \
    && php -r "if (!extension_loaded('curl')) { fwrite(STDERR, 'curl extension missing'); exit(1); }"

WORKDIR /var/www/html

COPY . /var/www/html/

RUN mkdir -p /var/www/html/uploads \
    && chown -R www-data:www-data /var/www/html/uploads /var/www/html/welcome.html /var/www/html/about_us.html \
    && chmod -R 775 /var/www/html/uploads

EXPOSE 80

CMD ["sh", "-c", "PORT=${PORT:-80}; sed -ri \"s/^Listen [0-9]+/Listen ${PORT}/\" /etc/apache2/ports.conf && sed -ri \"s/<VirtualHost \\*:[0-9]+>/<VirtualHost *:${PORT}>/\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
