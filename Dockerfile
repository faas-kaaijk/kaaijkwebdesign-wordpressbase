FROM wordpress:latest

# Eigen PHP-instellingen en Nederlandse tijdzone
COPY uploads.ini /usr/local/etc/php/conf.d/uploads.ini

# Zorg dat WordPress zelf ook 256M geheugen gebruikt (i.p.v. standaard 40M)
ENV WORDPRESS_CONFIG_EXTRA="define('WP_MEMORY_LIMIT', '256M');"

# Hello Dolly & Akismet standaard weghalen bij nieuwe sites
RUN rm -rf /usr/src/wordpress/wp-content/plugins/hello.php \
           /usr/src/wordpress/wp-content/plugins/akismet
