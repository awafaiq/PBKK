#!/usr/bin/env bash
set -e
cd "$(dirname "$0")"

if [ ! -d system ]; then
    echo "Folder system/ belum ada. Jalankan dulu: composer create-project codeigniter/framework Week-9 --no-dev"
    exit 1
fi

for app in tokobuah siakad merchhima; do
    echo "== $app"
    if [ -d application ]; then
        rm -rf "$app/_gabung"
        mkdir -p "$app/_gabung"
        cp -r application/. "$app/_gabung/"
        cp -r "$app/application/." "$app/_gabung/"
        rm -rf "$app/application"
        mv "$app/_gabung" "$app/application"
    fi
    if [ ! -f "$app/index.php" ]; then
        cp index.php "$app/index.php"
    fi
    sed -i "s#\$system_path = 'system';#\$system_path = '../system';#" "$app/index.php"
    sed -i "s/error_reporting(-1);/error_reporting(E_ALL \& ~E_DEPRECATED \& ~E_USER_DEPRECATED);/" "$app/index.php"
    mkdir -p "$app/application/cache/sessions"
    (cd "$app" && php index.php pasang)
done

rm -rf application index.php
echo "Selesai. Jalankan tiap aplikasi dari foldernya: cd tokobuah && php -S localhost:8081 router.php"
