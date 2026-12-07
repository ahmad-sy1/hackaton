#!/usr/bin/env bash
# Build the Stegemann Vinyl environment from scratch.
# Usage: ./scripts/setup.sh   (after: docker compose down -v for a clean start)

# shellcheck source=scripts/lib.sh
. "$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)/lib.sh"

say "1/4 Containers starten"
docker compose up -d db wordpress mailpit

printf 'Wachten op wp-config.php'
for _ in $(seq 1 60); do
  if docker compose exec -T wordpress test -f /var/www/html/wp-config.php 2>/dev/null; then
    printf ' klaar\n'
    break
  fi
  printf '.'
  sleep 2
done
if ! docker compose exec -T wordpress test -f /var/www/html/wp-config.php; then
  echo "wp-config.php is niet aangemaakt. Bekijk: docker compose logs wordpress"
  exit 1
fi

if wp core is-installed >/dev/null 2>&1; then
  echo "WordPress is al geinstalleerd. Voor een schone start eerst:"
  echo "  docker compose down -v"
  exit 1
fi

say "2/4 WordPress installeren"
wp core install \
  --url="${WP_URL}" \
  --title="Stegemann Vinyl" \
  --admin_user="${WP_ADMIN_USER}" \
  --admin_password="${WP_ADMIN_PASSWORD}" \
  --admin_email="${WP_ADMIN_EMAIL}" \
  --skip-email

wp language core install nl_NL --activate
wp option update blogdescription "Platenzaak sinds jaar en dag"
wp option update timezone_string "Europe/Amsterdam"
wp option update start_of_week 1
# Dutch date notation (the English default survives `wp core install`).
wp option update date_format "j F Y"
wp option update time_format "H:i"
wp rewrite structure '/%postname%/'

say "3/4 Thema en plug-ins"
wp theme install storefront --activate

wp plugin install woocommerce bbpress updraftplus limit-login-attempts-reloaded

# Translations BEFORE activating, so WooCommerce creates its pages in Dutch.
wp language plugin install --all nl_NL || true
wp language theme install --all nl_NL || true

wp plugin activate woocommerce bbpress updraftplus limit-login-attempts-reloaded

wp plugin delete akismet hello || true

wp plugin auto-updates enable --all
wp theme auto-updates enable --all

# Store orders in the WooCommerce order tables (HPOS), as documented in the ERD.
# WooCommerce leaves this to a deferred job otherwise, so one fresh install ends up
# on HPOS and the next on the old wp_posts storage. The fallback creates and syncs
# the tables first for the case where WooCommerce does not see a brand new shop.
# The --for-new-shop route is tried quietly: WooCommerce often does not consider a
# just-installed shop "new", and its refusal is not an error we need to show.
if ! wp wc hpos enable --for-new-shop >/dev/null 2>&1; then
  wp wc hpos sync
  wp wc hpos enable
fi
wp wc hpos status

say "4/4 Inrichten (winkel, pagina's, catalogus, forum, menu's, back-ups)"
for step in store pages catalog community navigation maintenance; do
  echo "-- ${step}.php"
  wp eval-file "/provision/${step}.php"
done

wp rewrite flush --hard

say "Klaar"
echo "Website : ${WP_URL}"
echo "Beheer  : ${WP_URL}/wp-admin/ (gebruiker ${WP_ADMIN_USER})"
echo "Mailpit : http://localhost:${MAILPIT_PORT}"
