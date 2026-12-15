# PHP 8.5 FPM Alpine (official image)
FROM php:8.5-fpm-alpine

# --- Extension yang sudah built-in di PHP 8.5 (tidak perlu install) ---
# ctype, curl, dom, fileinfo, mbstring, tokenizer, xml, opcache,
# json, hash, pdo, pdo_sqlite, mysqlnd, openssl, sodium, zip

# --- Build dependencies (dihapus setelah install) ---
RUN apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        linux-headers \
        libpng-dev \
        libjpeg-turbo-dev \
        freetype-dev \
        libzip-dev \
        libpq-dev \
    # --- Runtime dependencies ---
    && apk add --no-cache \
        libpng \
        libjpeg-turbo \
        freetype \
        libzip \
        libpq \
        unzip \
        git \
        bash \
    # --- Extension yang perlu di-install (belum built-in) ---
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        mysqli \
        pdo_mysql \
        pdo_pgsql \
        bcmath \
        gd \
        zip \
    # --- Bersihkan build deps ---
    && apk del .build-deps \
    && rm -rf /tmp/* /var/cache/apk/*

# --- Composer ---
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# --- Konfigurasi PHP kustom ---
COPY php/php.ini /usr/local/etc/php/conf.d/custom.ini

WORKDIR /var/www/html
