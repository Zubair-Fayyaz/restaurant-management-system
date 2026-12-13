FROM mcr.microsoft.com/devcontainers/php:1-8.3-bookworm

RUN apt-get update && apt-get install -y --no-install-recommends \
    default-mysql-client libicu-dev libzip-dev unzip git \
    && docker-php-ext-install pdo_mysql intl zip bcmath \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

WORKDIR /workspaces/restaurant-management-system
