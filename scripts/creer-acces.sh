#!/usr/bin/env bash
# Crée les accès super administrateur et administrateur.
# Les identifiants sont lus dans scripts/acces.env (ou, à défaut, dans .env).
# Usage : scripts/creer-acces.sh [--reinitialiser]
set -euo pipefail
cd "$(dirname "$0")/.."

[ -f scripts/acces.env ] && chmod 600 scripts/acces.env
php artisan migrate --force
php artisan donalde:acces scripts/acces.env "$@"
