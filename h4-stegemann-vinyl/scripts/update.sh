#!/usr/bin/env bash
# Update WordPress, plugins, themes and translations. Makes a backup first.
# Usage: ./scripts/update.sh

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
# shellcheck source=scripts/lib.sh
. "${SCRIPT_DIR}/lib.sh"

say "Eerst een back-up"
"${SCRIPT_DIR}/backup.sh"

say "Beschikbare updates"
wp core check-update || true
wp plugin list --update=available --fields=name,version,update_version || true
wp theme list --update=available --fields=name,version,update_version || true

say "WordPress bijwerken"
wp core update
wp core update-db

say "Plug-ins en thema's bijwerken"
wp plugin update --all
wp theme update --all

say "Vertalingen bijwerken"
wp language core update || true
wp language plugin update --all || true
wp language theme update --all || true

say "Controle"
wp core verify-checksums || true
wp plugin list --fields=name,status,version,auto_update

say "Klaar"
echo "Controleer de site op ${WP_URL} en de bestellingen in het beheer."
