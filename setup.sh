#!/usr/bin/env bash
# Baby Bloom — recovery script for a VM reset.
# Reinstalls the PHP / MariaDB / Composer runtime, recreates the
# baby_bloom database + user (from .env), recreates the baby-bloom
# systemd service, and restarts the site.
#
# Usage:  sudo bash setup.sh
#         (or ./setup.sh as root)
#
# It does NOT run migrations or seeders — run those separately after
# any seeder/photo work is finished:
#   php artisan migrate:fresh --seed
#
# The DB password is read from .env (DB_PASSWORD); it is never printed.

set -euo pipefail

PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$PROJECT_DIR"

if [ "$(id -u)" -ne 0 ]; then
  echo "Please run as root (sudo bash setup.sh)." >&2
  exit 1
fi

# --- 1. Packages ---------------------------------------------------------
apt-get update -o Acquire::Languages=none
DEBIAN_FRONTEND=noninteractive apt-get install -y --no-install-recommends \
  php8.3 php8.3-cli php8.3-common php8.3-mbstring php8.3-xml php8.3-curl \
  php8.3-zip php8.3-bcmath php8.3-intl php8.3-sqlite3 php8.3-mysql php8.3-gd \
  unzip git mariadb-server curl imagemagick python3-pil

# --- 2. Composer ---------------------------------------------------------
if ! command -v composer >/dev/null 2>&1; then
  curl -sS https://getcomposer.org/installer -o /tmp/composer-setup.php
  php /tmp/composer-setup.php --install-dir=/usr/local/bin --filename=composer
  rm -f /tmp/composer-setup.php
fi

# --- 3. MariaDB ----------------------------------------------------------
if ! systemctl is-active --quiet mariadb; then
  service mariadb start || systemctl start mariadb
fi

# --- 4. Database + user (credentials from .env) --------------------------
DB_NAME="$(grep '^DB_DATABASE=' .env | cut -d= -f2-)"
DB_USER="$(grep '^DB_USERNAME=' .env | cut -d= -f2-)"
DB_PASS="$(grep '^DB_PASSWORD=' .env | cut -d= -f2-)"
[ -n "$DB_NAME" ] && [ -n "$DB_USER" ] && [ -n "$DB_PASS" ] \
  || { echo ".env is missing DB_DATABASE, DB_USERNAME or DB_PASSWORD." >&2; exit 1; }

mysql -u root <<SQL
CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$DB_USER'@'127.0.0.1' IDENTIFIED BY '$DB_PASS';
CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';
ALTER USER '$DB_USER'@'127.0.0.1' IDENTIFIED BY '$DB_PASS';
ALTER USER '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';
GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'127.0.0.1';
GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'localhost';
FLUSH PRIVILEGES;
SQL

# --- 5. Dependencies (only if vendor is missing/broken) ------------------
if [ ! -f vendor/autoload.php ]; then
  composer install --no-interaction --prefer-dist
fi

# --- 6. systemd service --------------------------------------------------
cat > /etc/systemd/system/baby-bloom.service <<EOF
[Unit]
Description=Baby Bloom Laravel development server
After=network.target mariadb.service
Wants=mariadb.service

[Service]
Type=simple
User=root
WorkingDirectory=$PROJECT_DIR
ExecStart=/usr/bin/php artisan serve --host=127.0.0.1 --port=8000
Restart=on-failure
RestartSec=5

[Install]
WantedBy=multi-user.target
EOF

systemctl daemon-reload
systemctl enable baby-bloom.service
systemctl restart baby-bloom.service

# --- 7. Report -----------------------------------------------------------
echo
echo "Runtime recovered:"
php -v | head -1
composer -V
systemctl is-active mariadb baby-bloom
curl -s -o /dev/null -w 'Homepage: HTTP %{http_code} (500 is expected until migrate+seed runs)\n' http://127.0.0.1:8000
