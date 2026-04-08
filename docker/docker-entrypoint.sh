#!/bin/bash
set -e

log() { echo "[ossn] $*"; }

# ── 1. Wait for MySQL ──────────────────────────────────────────────────────────
log "Waiting for MySQL at ${OSSN_DB_HOST}:3306..."
MAX=60; COUNT=0
until php -r "
  new PDO(
    'mysql:host=' . getenv('OSSN_DB_HOST') . ';port=3306',
    getenv('OSSN_DB_USER'),
    getenv('OSSN_DB_PASS')
  );
  echo 'ok';
" 2>/dev/null | grep -q ok; do
  COUNT=$((COUNT+1))
  [ $COUNT -ge $MAX ] && log "MySQL never became ready." && exit 1
  log "  not ready yet ($COUNT/$MAX)..."; sleep 2
done
log "MySQL is ready."

# ── 2. Write OSSN config files (idempotent) ────────────────────────────────────
DB_CONF=/var/www/html/configurations/ossn.config.db.php
SITE_CONF=/var/www/html/configurations/ossn.config.site.php
DATA_DIR=/var/ossn-data

mkdir -p "$DATA_DIR"
chown -R www-data:www-data "$DATA_DIR"

if [ ! -f "$DB_CONF" ]; then
  log "Writing DB config..."
  php -r "
    file_put_contents('$DB_CONF',
      '<?php' . PHP_EOL .
      '\$Ossn->host     = \''. getenv('OSSN_DB_HOST') .'\';' . PHP_EOL .
      '\$Ossn->port     = \'3306\';' . PHP_EOL .
      '\$Ossn->user     = \''. getenv('OSSN_DB_USER') .'\';' . PHP_EOL .
      '\$Ossn->password = \''. getenv('OSSN_DB_PASS') .'\';' . PHP_EOL .
      '\$Ossn->database = \''. getenv('OSSN_DB_NAME') .'\';' . PHP_EOL
    );
    echo 'DB config written' . PHP_EOL;
  "
fi

if [ ! -f "$SITE_CONF" ]; then
  log "Writing site config..."
  php -r "
    file_put_contents('$SITE_CONF',
      '<?php' . PHP_EOL .
      '\$Ossn->url      = \''. getenv('OSSN_SITE_URL') .'/\';' . PHP_EOL .
      '\$Ossn->userdata = \'/var/ossn-data/\';' . PHP_EOL
    );
    echo 'Site config written' . PHP_EOL;
  "
fi

# ── 3. First-boot DB setup ─────────────────────────────────────────────────────
INSTALLED_FLAG=/var/www/html/.ossn_installed

if [ ! -f "$INSTALLED_FLAG" ]; then
  log "Installing OSSN database schema..."
  php /var/www/html/docker-setup.php
  touch "$INSTALLED_FLAG"
  log "First-boot setup complete."
else
  log "Already installed, skipping DB setup."
fi

# ── 4. Ensure .htaccess exists (required for URL routing and CSS serving) ──────
if [ ! -f /var/www/html/.htaccess ]; then
  cp /var/www/html/installation/configs/htaccess.dist /var/www/html/.htaccess
  log ".htaccess created from template."
fi

# ── 5. Fix permissions ─────────────────────────────────────────────────────────
chown -R www-data:www-data /var/www/html/configurations "$DATA_DIR"

log "Starting Apache..."
exec "$@"
