#!/usr/bin/env bash
set -euo pipefail

required=(
  resources/views/layouts/lab-portal.blade.php
  resources/css/app.css
  resources/css/core/tokens.css
  resources/css/core/base.css
  resources/css/core/layout.css
  resources/css/core/components.css
  resources/css/core/responsive.css
  resources/js/app.js
  resources/js/core/layout.js
  resources/js/core/feature-loader.js
  resources/js/core/http.js
  resources/js/core/evidence.js
)

for file in "${required[@]}"; do
  test -f "$file" || { echo "Missing: $file"; exit 1; }
done

grep -q "@stack('styles')" resources/views/layouts/lab-portal.blade.php
grep -q "@stack('scripts')" resources/views/layouts/lab-portal.blade.php
grep -q "data-theme-toggle" resources/views/layouts/lab-portal.blade.php
grep -q "data-mobile-nav-toggle" resources/views/layouts/lab-portal.blade.php
grep -q "import.meta.glob" resources/js/core/feature-loader.js
grep -q "bootLayout" resources/js/app.js

echo "Main layout inheritance: PASS"
