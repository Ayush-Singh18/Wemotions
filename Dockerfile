# ~/Desktop/Wemotions/Dockerfile
FROM php:8.1-cli

# install system deps & php extensions we need
RUN apt-get update && DEBIAN_FRONTEND=noninteractive apt-get install -y \
    libpq-dev \
    default-mysql-client \
    unzip \
    git \
    zip \
    libzip-dev \
    libicu-dev \
  && docker-php-ext-install pdo_pgsql \
  && docker-php-ext-install pdo_mysql \
  && docker-php-ext-install intl \
  && docker-php-ext-install zip \
  && rm -rf /var/lib/apt/lists/*

# copy composer from official image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# copy project files 
COPY . /app

# install php deps
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# expose port for php built-in server 
EXPOSE 8000

# default command used by your docker-compose 
CMD ["bash", "-lc", "php -S 0.0.0.0:8000 -t public"]
