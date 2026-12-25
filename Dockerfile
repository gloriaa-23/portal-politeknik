FROM frapposito/frankenphp:8.4

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libjpeg-dev \
    libzip-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libpq-dev \
    libcurl4-openssl-dev \
    zip \
    unzip \
    nodejs \
    npm \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install \
    pdo_mysql \
    pdo_pgsql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    xml \
    tokenizer \
    ctype \
    intl \
    && docker-php-ext-enable redis

# Copy Composer and install production dependencies
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Copy composer files first for layer caching
COPY composer.json composer.lock ./

# Install Composer production dependencies only (no dev)
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts \
    && composer clear-cache

# Copy application files (excluding Dockerignore items)
COPY . .

# Copy Caddyfile for FrankenPHP configuration
COPY Caddyfile /etc/caddy/Caddyfile

# Set Laravel storage and bootstrap cache permissions
RUN chmod -R 775 storage bootstrap/cache && \
    chown -R www-data:www-data storage bootstrap/cache

# Build frontend assets with Node.js (Vite + Tailwind + Alpine)
RUN npm install --production 2>/dev/null && \
    npm run build 2>/dev/null || true

# Expose port 80
EXPOSE 80

# Start FrankenPHP with Caddy
CMD ["frankenphp", "run", \
    "--address", ":80", \
    "--config", "/etc/caddy/Caddyfile", \
    "--document-root", "/app/public"]