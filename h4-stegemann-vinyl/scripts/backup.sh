#!/usr/bin/env bash
# Backup to backups/<date-time>/: a database export and a tar of wp-content.
# Usage: ./scripts/backup.sh

# shellcheck source=scripts/lib.sh
. "$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)/lib.sh"

STAMP="$(date +%Y-%m-%d-%H%M%S)"
DEST="backups/${STAMP}"

mkdir -p "${DEST}"

say "Database exporteren"
wp db export "/backups/${STAMP}/database.sql"

say "wp-content inpakken"
cli tar -czf "/backups/${STAMP}/wp-content.tar.gz" -C /var/www/html wp-content

say "Klaar"
du -sh "${DEST}"
ls -l "${DEST}"
echo "Terugzetten met: ./scripts/restore.sh ${DEST}"
