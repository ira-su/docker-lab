#!/bin/sh
set -eu
docker compose config -q
docker compose exec -T www php -l /var/www/html/index.php
html=$(curl --retry 5 --retry-connrefused -fsS http://127.0.0.1:8001/)
for name in William Marc John Анна Михаил София; do
    printf '%s' "$html" | grep -qF "<td>$name</td>" || { echo "Нет записи $name"; exit 1; }
done
curl -fsS http://127.0.0.1:8000/ | grep -qi phpmyadmin
echo 'Обе таблицы и phpMyAdmin доступны.'
