#!/usr/bin/env bash
# Restore a backup made by backup.sh. Overwrites the database and wp-content.
# Usage: ./scripts/restore.sh backups/<date-time>

# shellcheck source=scripts/lib.sh
. "$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)/lib.sh"

if [ "$#" -ne 1 ]; then
  echo "Gebruik: ./scripts/restore.sh backups/<datum-tijd>"
  echo "Beschikbaar:"
  ls -1 backups 2>/dev/null || echo "  (nog geen back-ups)"
  exit 1
fi

SOURCE="${1%/}"
STAMP="$(basename "${SOURCE}")"

for file in database.sql wp-content.tar.gz; do
  if [ ! -f "${SOURCE}/${file}" ]; then
    echo "Niet gevonden: ${SOURCE}/${file}"
    exit 1
  fi
done

echo "Dit zet de back-up van ${STAMP} terug."
echo "De huidige database en wp-content worden overschreven. Dit kun je niet ongedaan maken."
printf 'Typ JA om door te gaan: '
read -r answer
if [ "${answer}" != "JA" ]; then
  echo "Afgebroken, er is niets gewijzigd."
  exit 1
fi

say "Database terugzetten"
wp db reset --yes
wp db import "/backups/${STAMP}/database.sql"

say "wp-content terugzetten"
cli tar -xzf "/backups/${STAMP}/wp-content.tar.gz" -C /var/www/html

wp cache flush || true
wp rewrite flush --hard

say "Klaar"
echo "Controleer de site op ${WP_URL}"
