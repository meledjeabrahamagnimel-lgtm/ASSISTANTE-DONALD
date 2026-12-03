#!/usr/bin/env bash
# Crée (ou met à jour) les accès super administrateur et administrateur.
# Usage : scripts/creer-acces.sh [--reinitialiser]
set -euo pipefail
cd "$(dirname "$0")/.."

if [ ! -f scripts/acces.env ]; then
    echo "scripts/acces.env manquant : copiez scripts/acces.env.example et remplissez-le." >&2
    exit 1
fi

chmod 600 scripts/acces.env
php artisan migrate --force
php artisan donalde:acces scripts/acces.env "$@"
