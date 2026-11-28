#!/usr/bin/env bash
# Shared helpers for the Stegemann Vinyl scripts. Sourced, not executed.

set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_DIR="$(cd "${SCRIPT_DIR}/.." && pwd)"
cd "${PROJECT_DIR}"

if [ ! -f .env ]; then
  echo "Er is nog geen .env. Kopieer .env.example naar .env en vul eigen wachtwoorden in:"
  echo "  cp .env.example .env"
  exit 1
fi

set -a
# shellcheck disable=SC1091
. ./.env
set +a

for var in DB_NAME DB_USER DB_PASSWORD DB_ROOT_PASSWORD WP_PORT MAILPIT_PORT WP_URL \
           WP_ADMIN_USER WP_ADMIN_PASSWORD WP_ADMIN_EMAIL DEMO_USER_PASSWORD; do
  if [ -z "${!var:-}" ]; then
    echo "Ontbrekende instelling in .env: ${var}"
    exit 1
  fi
done

say() { printf '\n== %s\n' "$*"; }

# Run WP-CLI in the cli container.
wp() {
  docker compose run --rm -T cli wp "$@"
}

# Run any other command in the cli container (tar, sh, ...).
cli() {
  docker compose run --rm -T --entrypoint "" cli "$@"
}
