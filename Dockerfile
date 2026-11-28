
# =========================================================
# Stage 1: Build frontend assets
# =========================================================
FROM node:22-alpine AS frontend-builder

WORKDIR /app

# Install frontend dependencies
COPY package.json package-lock.json ./
RUN npm ci

# Copy frontend source files
COPY vite.config.js ./
COPY resources ./resources
COPY public ./public

# Build production assets
RUN npm run build


# =========================================================
# Stage 2: Install production PHP dependencies
# =========================================================
FROM composer:2 AS composer-builder

WORKDIR /app

# Copy Composer dependency definitions first for better caching
COPY composer.json composer.lock ./

# Install production dependencies only
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

# Copy Laravel application source
COPY . .

# Ensure Laravel cache directory exists
RUN mkdir -p bootstrap/cache

# Generate optimized autoloader and discover Laravel packages
RUN composer dump-autoload \
    --no-dev \
    --optimize


# =========================================================
# Stage 3: Production PHP-FPM runtime
# =========================================================
FROM php:8.5-fpm-alpine AS production

WORKDIR /var/www/html

# Update Alpine packages to apply security fixes
RUN apk upgrade --no-cache

# Runtime libraries and PHP extension build dependencies
RUN apk add --no-cache \
        icu-libs \
        libpq \
        libzip \
        oniguruma \
    && apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        icu-dev \
        postgresql-dev \
        libzip-dev \
        oniguruma-dev \
    && docker-php-ext-install -j2 \
        bcmath \
        intl \
        pcntl \
        pdo_pgsql \
        zip \
    && pecl channel-update pecl.php.net \
    && pecl install apcu \
    && docker-php-ext-enable apcu \
    && apk del .build-deps

# Create an unprivileged application user and group
RUN addgroup -S -g 10001 market \
    && adduser -S -D -H -u 10001 -G market market

# Configure PHP-FPM to use the application user
RUN sed -i \
    -e 's/^user = .*/user = market/' \
    -e 's/^group = .*/group = market/' \
    /usr/local/etc/php-fpm.d/www.conf

# Copy Laravel application from Composer stage
COPY --from=composer-builder --chown=market:market /app /var/www/html

# Copy production frontend assets
COPY --from=frontend-builder --chown=market:market /app/public/build /var/www/html/public/build

# Prepare Laravel writable directories
RUN mkdir -p \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && chown -R market:market \
        storage \
        bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

# PHP production configuration
RUN { \
        echo 'opcache.enable=1'; \
        echo 'opcache.enable_cli=0'; \
        echo 'opcache.memory_consumption=128'; \
        echo 'opcache.interned_strings_buffer=16'; \
        echo 'opcache.max_accelerated_files=20000'; \
        echo 'opcache.validate_timestamps=0'; \
        echo 'expose_php=Off'; \
        echo 'memory_limit=256M'; \
        echo 'upload_max_filesize=10M'; \
        echo 'post_max_size=12M'; \
        echo 'max_execution_time=60'; \
    } > /usr/local/etc/php/conf.d/production.ini

# Run PHP-FPM as a non-root user
USER market

# PHP-FPM listens internally on port 9000
EXPOSE 9000

# Keep PHP-FPM in the foreground
CMD ["php-fpm", "-F"]


# =========================================================
# Stage 4: Production Nginx runtime
# =========================================================
FROM nginxinc/nginx-unprivileged:alpine AS nginx

# Set working directory
WORKDIR /var/www/html

# Temporarily switch to root to update Alpine packages
USER root

# Apply Alpine security updates
RUN apk upgrade --no-cache

# Restore the unprivileged Nginx user
USER nginx

# Copy Laravel public directory from PHP production stage
COPY --from=production /var/www/html/public ./public

# Copy Nginx configuration
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf

# Nginx listens internally on port 8080
EXPOSE 8080

