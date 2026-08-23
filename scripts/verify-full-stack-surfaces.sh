#!/usr/bin/env bash
set -euo pipefail

root=$(git rev-parse --show-toplevel)
cd "$root"
fail=0
count=0
while IFS= read -r branch; do
  [[ -z "$branch" ]] && continue
  slug=${branch#feat/}; slug=${slug%%/*}
  count=$((count+1))
  required=(
    ".env.example"
    "config/${slug}.php"
    "routes/web.php"
    "resources/views/${slug}/index.blade.php"
    "resources/css/features/${slug}.css"
    "resources/js/features/${slug}.js"
    "docs/${slug}/README.md"
    "docs/${slug}/database.md"
    "docs/${slug}/implementation-guide.md"
    "docs/${slug}/CHANGELOG.md"
  )
  for file in "${required[@]}"; do
    if ! git cat-file -e "${branch}:${file}" 2>/dev/null; then
      echo "MISSING ${branch}:${file}"
      fail=1
    fi
  done
  if ! git show "${branch}:.env.example" | grep -q "LAB_$(echo "$slug" | tr '[:lower:]-' '[:upper:]_')_ENABLED="; then
    echo "MISSING ENV ${branch}"
    fail=1
  fi
done < <(grep -oE '`feat/[^`]+`' README.md | tr -d '`' | sort -u | while read -r b; do git show-ref --verify --quiet "refs/heads/$b" && echo "$b"; done)

echo "Checked final curricula: $count"
if [[ $fail -ne 0 ]]; then exit 1; fi
echo "Full-stack surface verification: PASS"
