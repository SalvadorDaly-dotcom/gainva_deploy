FROM php:8.2-fpm

# Instalar dependencias de PHP y del sistema
RUN apt-get update && apt-get install -y \
    git curl zip unzip libpng-dev libonig-dev libxml2-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# --- INICIO de la sección para Node.js (Vite) ---

# Instalar Node.js y npm (usando una versión LTS recomendada)
# Adaptar si se necesita una versión específica de Node.js
RUN curl -sL https://deb.nodesource.com/setup_18.x | bash - \
    && apt-get install -y nodejs \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# --- FIN de la sección para Node.js (Vite) ---

# Configuración PHP
COPY .docker/php/php.ini /usr/local/etc/php/conf.d/php.ini

# Directorio de trabajo
WORKDIR /var/www/html

# Copiar proyecto completo
COPY . .

# Copiar ejemplo de env
COPY .env.example .env

# Instalar dependencias PHP con un timeout extendido
RUN COMPOSER_MAX_PARALLEL_DOWNLOADS=4 COMPOSER_PROCESS_TIMEOUT=3600 composer install --no-interaction --optimize-autoloader --prefer-dist

# Paso 1: Instalar dependencias de Node.js (Vite)
RUN npm install

# Paso 2: Compilar el Frontend (genera manifest.json, si es necesario para el build inicial)
# Si solo necesitas el entorno listo y vas a usar `npm run dev` en desarrollo, puedes comentar esta línea.
# Para producción, es crucial descomentar esta línea.
RUN npm run build

# Generar key de Laravel
RUN php artisan key:generate

# Permisos para storage y cache
RUN chown -R www-data:www-data storage bootstrap/cache

CMD ["php-fpm"]
EXPOSE 9000