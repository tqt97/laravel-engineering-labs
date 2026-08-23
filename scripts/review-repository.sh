#!/usr/bin/env bash
set -euo pipefail

printf '\n== Main PHP syntax ==\n'
bash scripts/verify-php-syntax.sh

printf '\n== Main layout ==\n'
bash scripts/verify-main-layout.sh

printf '\n== Main database fixtures ==\n'
python scripts/verify-database-fixtures.py

printf '\n== Intermediate labs ==\n'
bash scripts/verify-intermediate-labs.sh

printf '\n== Level 1-4 curricula ==\n'
python scripts/verify-level-curricula.py

printf '\n== Git whitespace ==\n'
git diff --check

printf '\nStatic repository review: PASS\n'
printf 'Runtime checks still require composer install + npm install.\n'
