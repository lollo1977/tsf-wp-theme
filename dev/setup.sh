#!/bin/sh
set -eu
cd /var/www/html
for attempt in $(seq 1 60); do
  if [ -s wp-config.php ] && [ -f wp-settings.php ]; then break; fi
  sleep 2
done
WP_PORT="${WORDPRESS_PORT:-8085}"
WP_URL="http://localhost:${WP_PORT}"
if ! wp core is-installed; then
  wp core install --url="$WP_URL" --title="Tagliate Senza Frontiere" --admin_user=editorial --admin_password=mockup-editorial-local --admin_email=editorial@example.test --skip-email
else
  wp option update siteurl "$WP_URL"
  wp option update home "$WP_URL"
fi
if ! wp language core is-installed it_IT; then
  wp language core install it_IT
fi
if ! wp option get tsf_dev_locale_initialized >/dev/null 2>&1; then
  wp site switch-language it_IT
  wp option update tsf_dev_locale_initialized 1
fi
wp theme activate tagliate
if [ -z "$(wp option get permalink_structure)" ]; then
  wp rewrite structure '/%postname%'
else
  wp rewrite flush
fi
wp eval-file /opt/tsf-dev/import.php
HOME_ID="$(wp post list --post_type=page --name=home --field=ID --format=ids)"
if [ -n "$HOME_ID" ]; then
  wp option update show_on_front page
  wp option update page_on_front "$HOME_ID"
fi
