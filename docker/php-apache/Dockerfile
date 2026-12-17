FROM php:8.4-apache

# Estensioni PHP: gd (immagini), mysqli e pdo_mysql (MariaDB)
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libpng-dev \
        libwebp-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" gd mysqli pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

# Configurazione PHP di sviluppo + impostazioni locali
RUN cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"
COPY conf.d/dev.ini "$PHP_INI_DIR/conf.d/dev.ini"

# Abilita .htaccess nella web root (ErrorDocument, ecc.)
RUN printf '<Directory /var/www/html>\n    AllowOverride All\n</Directory>\n' \
        > /etc/apache2/conf-available/kart-arena.conf \
    && a2enconf kart-arena \
    && a2enmod rewrite
