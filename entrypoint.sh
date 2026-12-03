#!/usr/bin/env bash
set -e

# Ajusta o Apache para escutar na porta definida pelo Render (ou 80 por defeito)
PORT=${PORT:-80}
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf

# Otimizações e migrações em tempo de execução
php artisan storage:link || true
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force

# Inicia o Apache em primeiro plano
exec apache2-foreground