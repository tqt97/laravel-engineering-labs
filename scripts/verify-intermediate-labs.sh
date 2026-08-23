#!/usr/bin/env bash
set -euo pipefail

expected=30
classes=$(find app/Labs/Intermediate -maxdepth 1 -name '*Lab.php' | wc -l | tr -d ' ')
docs=$(find docs/intermediate -mindepth 1 -maxdepth 1 -type d | wc -l | tr -d ' ')

[[ "$classes" -eq "$expected" ]] || { echo "FAIL: expected $expected classes, got $classes"; exit 1; }
[[ "$docs" -eq "$expected" ]] || { echo "FAIL: expected $expected doc dirs, got $docs"; exit 1; }

for dir in docs/intermediate/*/; do
  [[ -f "${dir}README.md" ]] || { echo "FAIL: missing ${dir}README.md"; exit 1; }
  [[ -f "${dir}implementation-guide.md" ]] || { echo "FAIL: missing ${dir}implementation-guide.md"; exit 1; }
  [[ -f "${dir}database.md" ]] || { echo "FAIL: missing ${dir}database.md"; exit 1; }
  [[ -f "${dir}CHANGELOG.md" ]] || { echo "FAIL: missing ${dir}CHANGELOG.md"; exit 1; }
  [[ -f "${dir}diff-guide.md" ]] || { echo "FAIL: missing ${dir}diff-guide.md"; exit 1; }
done

for f in app/Labs/Intermediate/*Lab.php tests/Feature/Intermediate/*LabTest.php config/lab-*.php; do
  php -l "$f" >/dev/null
done
node --check resources/js/app.js
php -l routes/web.php >/dev/null

echo "Intermediate lab verification: PASS ($expected curricula)"
