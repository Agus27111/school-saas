#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"

ENV_CURRENT=".env"
ENV_PROD=".env.production"
ENV_BACKUP=".env.backup"

GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m'

info()  { echo -e "${GREEN}[INFO]${NC} $1"; }
warn()  { echo -e "${YELLOW}[WARN]${NC} $1"; }
error() { echo -e "${RED}[ERROR]${NC} $1" >&2; }

# ── Masuk ke mode produksi ────────────────────────────────────────────────
enter_production() {
    if [ ! -f "$ENV_PROD" ]; then
        error "$ENV_PROD tidak ditemukan. Jalankan dengan argumen 'zip' untuk hanya membuat paket."
        exit 1
    fi

    # Backup .env lokal saat ini, lalu pakai .env.production
    cp "$ENV_CURRENT" "$ENV_BACKUP"
    info "Backup .env sekarang -> $ENV_BACKUP"
    cp "$ENV_PROD" "$ENV_CURRENT"
    info "Aktifkan $ENV_PROD -> .env"

    # Optimasi cache untuk produksi
    php artisan optimize
    info "Cache config/route/event/view berhasil dioptimasi (APP_ENV=production)"

    # Jalankan migrasi (jika gagal, tetap lanjut — periksa konfigurasi DB)
    if php artisan migrate --force; then
        info "Migrasi database berhasil."
    else
        warn "Migrasi gagal. Periksa konfigurasi DATABASE di $ENV_PROD."
    fi
}

# ── Kembali ke mode lokal / development ───────────────────────────────────
restore_local() {
    if [ ! -f "$ENV_BACKUP" ]; then
        error "Backup $ENV_BACKUP tidak ditemukan."
        exit 1
    fi

    cp "$ENV_BACKUP" "$ENV_CURRENT"
    php artisan optimize:clear
    info "Mode lokal dipulihkan dari $ENV_BACKUP, cache dibersihkan."
}

# ── Bungkus paket deploy (core + public) ──────────────────────────────────
make_zip() {
    rm -f deploy-core.zip deploy-public.zip

    # ke 1: paket inti aplikasi
    info "Membuat deploy-core.zip ..."
    zip -r deploy-core.zip . -x "*.git*" "*node_modules*" "*tests*" "*.env" "*.env.example" "*.env.backup" "*README.md*" "*phpunit.xml*" "public/*"
    zip -u deploy-core.zip public/build/manifest.json

    # ke 2: paket folder public (asset frontend)
    info "Membuat deploy-public.zip ..."
    ( cd public && zip -r ../deploy-public.zip . -x "index.php" )

    info "Selesai: deploy-core.zip + deploy-public.zip"
    ls -lh deploy-core.zip deploy-public.zip
}

usage() {
    echo "Penggunaan: $0 [production|zip|local]"
    echo "  production  Masuk mode produksi + migrasi + buat paket zip (default)"
    echo "  zip         Hanya membuat paket deploy (tanpa ubah .env)"
    echo "  local       Kembali ke mode lokal (restore .env.backup)"
}

case "${1:-}" in
    local|--local)
        restore_local
        ;;
    zip|--zip)
        make_zip
        ;;
    ""|production|--production)
        enter_production
        make_zip
        ;;
    *)
        usage
        exit 1
        ;;
esac