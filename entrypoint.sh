#!/bin/bash
set -e

# Default to port 80 if PORT is not set
PORT="${PORT:-80}"

echo "Starting Apache on port $PORT..."

# Update Apache configuration to listen on the dynamic $PORT
sed -i "s/Listen 80/Listen $PORT/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost \*:$PORT>/g" /etc/apache2/sites-available/000-default.conf

# Execute Apache in foreground
exec apache2-foreground
