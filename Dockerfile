# syntax=docker/dockerfile:1
FROM php:8.2-apache

LABEL org.opencontainers.image.title="php-tasks-app" \
      org.opencontainers.image.description="Gestionnaire de tâches DevOps — PHP/Apache/MySQL" \
      org.opencontainers.image.authors="Abdoul Salam DIALLO"

# Installer les extensions PHP nécessaires
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    curl \
    && docker-php-ext-install pdo pdo_mysql \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Activer mod_rewrite Apache
RUN a2enmod rewrite

WORKDIR /var/www/html

# Copier les fichiers de l application
COPY app/ .

# Permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=30s --retries=3 \
  CMD curl -fsS http://localhost/health.php | grep -q '"status":"ok"' || exit 1
