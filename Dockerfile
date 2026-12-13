FROM wordpress:latest

# Eigen PHP-instellingen en Nederlandse tijdzone
COPY uploads.ini /usr/local/etc/php/conf.d/uploads.ini

# Hello Dolly & Akismet standaard weghalen bij nieuwe sites
RUN rm -rf /usr/src/wordpress/wp-content/plugins/hello.php \
           /usr/src/wordpress/wp-content/plugins/akismet

RUN echo 'SetEnvIfNoCase X-Forwarded-Proto "https" HTTPS=on' > /etc/apache2/conf-enabled/reverse-proxy.conf

COPY --chown=www-data:www-data mu-plugins/ /usr/src/wordpress/wp-content/mu-plugins/
