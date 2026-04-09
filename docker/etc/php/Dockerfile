FROM php:8.5-fpm

# Instalar extensiones PDO SQLite (ya incluida en la imagen base)
# y herramientas de desarrollo
RUN apt-get update && apt-get install -y \
    zip \
    unzip \
    git \
    libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Configurar permisos
ARG USER_ID=1000
ARG GROUP_ID=1000

WORKDIR /var/www/html

EXPOSE 9000

CMD ["php-fpm"]
