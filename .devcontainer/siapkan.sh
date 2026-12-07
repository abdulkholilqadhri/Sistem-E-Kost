#!/usr/bin/env bash
set -e

echo "==> Menyiapkan lingkungan E-Kost"

[ -f .env ] || cp .env.example .env
touch database/database.sqlite

# Codespaces melayani aplikasi lewat alamat *.app.github.dev, bukan
# localhost. Sanctum hanya melampirkan sesi pada domain yang terdaftar,
# jadi tanpa dua baris ini setiap halaman akan menjawab
# "Unauthenticated." meski pengguna sudah masuk.
if [ -n "$CODESPACE_NAME" ]; then
    ALAMAT="${CODESPACE_NAME}-8000.${GITHUB_CODESPACES_PORT_FORWARDING_DOMAIN}"
    sed -i "s|^APP_URL=.*|APP_URL=https://${ALAMAT}|" .env
    sed -i "s|^SANCTUM_STATEFUL_DOMAINS=.*|SANCTUM_STATEFUL_DOMAINS=${ALAMAT}|" .env
    grep -q '^SANCTUM_STATEFUL_DOMAINS=' .env || echo "SANCTUM_STATEFUL_DOMAINS=${ALAMAT}" >> .env
fi

composer install --no-interaction
php artisan key:generate --no-interaction
php artisan migrate --force
php artisan db:seed --force
npm install
npm run build

echo
echo "================================================"
echo " Siap. Jalankan:  php artisan serve"
echo
echo " Akun demo, kata sandi semuanya 'password':"
echo "   penyewa@ekost.test"
echo "   pemilik@ekost.test"
echo "   admin@ekost.test"
echo
echo " Jalankan test:   php artisan test"
echo " Harus 125 passed"
echo "================================================"
