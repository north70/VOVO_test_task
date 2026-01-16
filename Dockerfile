FROM php:8.4-cli-alpine

WORKDIR /app

# Устанавливаем необходимые пакеты и PHP расширения
RUN apk add --no-cache \
        bash \
        git \
        zip \
        unzip \
        libpq \
        postgresql-dev \
        oniguruma-dev \
    && docker-php-ext-install pdo_pgsql mbstring bcmath pcntl

# Устанавливаем Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1

# Копируем весь код сразу
COPY src/ /app

# Устанавливаем зависимости Composer
RUN composer install --no-interaction --prefer-dist

# Права на storage и cache
RUN mkdir -p /app/storage /app/bootstrap/cache \
    && chmod -R 775 /app/storage /app/bootstrap/cache

# Открываем порт
EXPOSE 8000

# Запуск встроенного сервера Laravel
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]