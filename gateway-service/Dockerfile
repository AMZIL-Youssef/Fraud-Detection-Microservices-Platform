# Use explicit platform and newer base tag to force refresh
FROM --platform=linux/amd64 php:8.2-cli-bookworm

RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl \
    libcurl4-openssl-dev \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www

# Copy existing application directory contents
COPY . .

# Install dependencies
RUN composer install --no-dev --optimize-autoloader

# Set permissions for Laravel
RUN chmod -R 777 storage bootstrap/cache

# Create .env file
RUN cp .env.example .env

# Reset Entrypoint to ensure we control execution
ENTRYPOINT []

# Expose port 8000 and start PHP server
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]