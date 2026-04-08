FROM php:8.2-apache

# Install PHP extensions required by OSSN
RUN apt-get update && apt-get install -y \
    libpng-dev libjpeg-dev libfreetype6-dev \
    libzip-dev zip unzip curl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd pdo pdo_mysql mysqli zip exif \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Apache config — allow .htaccess overrides for OSSN's pretty URLs
RUN sed -i 's|AllowOverride None|AllowOverride All|g' /etc/apache2/apache2.conf

# Build context is the project root (run: podman build -f docker/Dockerfile .)
# Copy OSSN 9.4 source into the image
COPY docker/ossn-src/ /var/www/html/

# Copy the OssnGDPR plugin into the components directory
COPY OssnGDPR/ /var/www/html/components/OssnGDPR/

# Copy entrypoint
COPY docker/docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Create data directory and set permissions
RUN mkdir -p /var/ossn-data \
    && chown -R www-data:www-data /var/www/html /var/ossn-data \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && find /var/www/html -type f -exec chmod 644 {} \;

EXPOSE 80

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["apache2-foreground"]
