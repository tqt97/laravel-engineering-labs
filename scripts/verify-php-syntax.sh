#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

mapfile -d '' files < <(find app tests database -type f -name '*.php' -print0 2>/dev/null || true)
for file in "${files[@]}"; do
  php -l "$file" >/dev/null
done
printf 'PHP syntax: PASS (%d files)\n' "${#files[@]}"
