#!/usr/bin/env bash
set -euo pipefail

required=(
  composer.json package.json vite.config.js .env.example
  config/app.php config/database.php config/cache.php config/session.php
  config/logging.php config/filesystems.php config/queue.php config/mail.php
  routes/web.php resources/views/layouts/lab-portal.blade.php
  resources/css/app.css resources/js/app.js
  database/seeders/DatabaseSeeder.php
)

for path in "${required[@]}"; do
  [[ -f "$path" ]] || { echo "MISSING: $path" >&2; exit 1; }
done

php_files=$(find app config database routes tests -name '*.php' -type f | sort)
while IFS= read -r file; do php -l "$file" >/dev/null; done <<< "$php_files"

js_files=$(find resources/js -name '*.js' -type f | sort)
while IFS= read -r file; do node --check "$file" >/dev/null; done <<< "$js_files"
node --check vite.config.js >/dev/null

php -r 'json_decode(file_get_contents("composer.json"), true, 512, JSON_THROW_ON_ERROR);'
node -e 'JSON.parse(require("fs").readFileSync("package.json", "utf8"));'
git diff --check

echo "Runtime surface verification: PASS"
