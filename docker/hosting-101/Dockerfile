# syntax=docker/dockerfile:1.7
# Hosting-101.com — Production Stateless WordPress Container for AWS ECS Fargate
# Stack: PHP 8.4-FPM (OPcache + JIT + Memcached) + Nginx + WordPress Latest Stable

ARG PHP_VERSION=8.4
ARG WP_VERSION=6.8.1

# -----------------------------------------------------------------------------
# Stage 1: Fetch & verify clean WordPress core files
# -----------------------------------------------------------------------------
FROM alpine:3.21 AS wp-source
ARG WP_VERSION
RUN apk add --no-cache curl tar ca-certificates \
    && mkdir -p /usr/src/wordpress \
    && curl -fsSL "https://wordpress.org/wordpress-${WP_VERSION}.tar.gz" -o /tmp/wordpress.tar.gz \
    && tar -xzf /tmp/wordpress.tar.gz -C /usr/src \
    && rm -f /tmp/wordpress.tar.gz \
    && rm -rf /usr/src/wordpress/wp-content/themes/twenty* \
              /usr/src/wordpress/wp-content/plugins/hello.php \
              /usr/src/wordpress/wp-content/plugins/akismet \
              /usr/src/wordpress/readme.html \
              /usr/src/wordpress/license.txt

# -----------------------------------------------------------------------------
# Stage 2: Build PHP 8.4 extensions (memcached, imagick, gd, intl, zip, mysqli)
# -----------------------------------------------------------------------------
FROM php:${PHP_VERSION}-fpm-alpine AS php-builder

RUN apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        libmemcached-dev \
        zlib-dev \
        cyrus-sasl-dev \
        icu-dev \
        libzip-dev \
        libpng-dev \
        libjpeg-turbo-dev \
        libwebp-dev \
        freetype-dev \
        imagemagick-dev \
        linux-headers \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
        mysqli \
        pdo_mysql \
        gd \
        intl \
        zip \
        exif \
        opcache \
        bcmath \
    && pecl install --configureoptions='enable-memcached-igbinary="no" enable-memcached-msgpack="no" enable-memcached-json="no" enable-memcached-protocol="no" enable-memcached-sasl="yes"' memcached \
    && pecl install imagick \
    && docker-php-ext-enable memcached imagick

# -----------------------------------------------------------------------------
# Stage 3: Production Runtime (Nginx + PHP-FPM + Supervisor, Stateless for Fargate)
# -----------------------------------------------------------------------------
FROM php:${PHP_VERSION}-fpm-alpine AS runtime

LABEL org.opencontainers.image.title="hosting-101-wordpress" \
      org.opencontainers.image.description="Stateless WordPress 6.8 + PHP 8.4 + Nginx + Memcached runtime for AWS ECS Fargate" \
      org.opencontainers.image.vendor="hosting-101.com"

# Install minimal runtime shared libraries, Nginx, Supervisor, curl, and AWS RDS Global CA bundle
RUN apk add --no-cache \
        nginx \
        supervisor \
        curl \
        ca-certificates \
        tzdata \
        libmemcached-libs \
        cyrus-sasl \
        icu-libs \
        libzip \
        libpng \
        libjpeg-turbo \
        libwebp \
        freetype \
        imagemagick \
        fcgi \
    && curl -fsSL https://truststore.pki.rds.amazonaws.com/global/global-bundle.pem -o /etc/ssl/certs/rds-global-bundle.pem \
    && mkdir -p /var/www/html /run/nginx /var/log/supervisor /var/cache/nginx \
    && chown -R www-data:www-data /var/www/html /var/cache/nginx /run/nginx

# Copy compiled PHP extensions and configuration from builder
COPY --from=php-builder /usr/local/lib/php/extensions/ /usr/local/lib/php/extensions/
COPY --from=php-builder /usr/local/etc/php/conf.d/ /usr/local/etc/php/conf.d/

# Copy tuned PHP, Nginx, and Supervisor configs
COPY docker/php/php-production.ini /usr/local/etc/php/conf.d/90-production.ini
COPY docker/php/opcache-jit.ini /usr/local/etc/php/conf.d/95-opcache-jit.ini
COPY docker/php/www.conf /usr/local/etc/php-fpm.d/www.conf
COPY docker/nginx/nginx.conf /etc/nginx/nginx.conf
COPY docker/nginx/default.conf /etc/nginx/http.d/default.conf
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Copy WordPress Core
COPY --from=wp-source --chown=www-data:www-data /usr/src/wordpress /var/www/html

# Copy AWS-ready wp-config.php, Memcached object-cache drop-in, and hosting-101 theme
COPY --chown=www-data:www-data wp-config.php /var/www/html/wp-config.php
COPY --chown=www-data:www-data wp-content/object-cache.php /var/www/html/wp-content/object-cache.php
COPY --chown=www-data:www-data wp-content/themes/hosting-101 /var/www/html/wp-content/themes/hosting-101

# Ensure EFS uploads mount point exists with correct permissions
RUN mkdir -p /var/www/html/wp-content/uploads \
    && chown -R www-data:www-data /var/www/html/wp-content/uploads

WORKDIR /var/www/html

EXPOSE 8080

# Lightweight ALB/ECS container healthcheck hitting Nginx liveness endpoint (zero DB load)
HEALTHCHECK --interval=15s --timeout=3s --start-period=15s --retries=3 \
    CMD curl -fsS http://127.0.0.1:8080/health || exit 1

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
