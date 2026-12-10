#!/bin/sh
set -eu
PORT="${PORT:-80}"
# Apache в Render должен слушать порт из окружения, а не 80.
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:.*/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
mkdir -p /var/www/html/data
chown -R www-data:www-data /var/www/html/data
exec apache2-foreground
