#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

fail=0
features=0
branches=0

mapfile -t all_branches < <(git for-each-ref --format='%(refname:short)' refs/heads/feat/ | sort)
branches=${#all_branches[@]}
mapfile -t feature_names < <(printf '%s\n' "${all_branches[@]}" | cut -d/ -f2 | sort -u)
features=${#feature_names[@]}

for feature in "${feature_names[@]}"; do
  mapfile -t chain < <(
    git for-each-ref --format='%(refname:short)' "refs/heads/feat/${feature}/" |
    while read -r branch; do
      printf '%08d %s\n' "$(git rev-list --count "$branch")" "$branch"
    done | sort -n | cut -d' ' -f2-
  )

  for ((i=1; i<${#chain[@]}; i++)); do
    if ! git merge-base --is-ancestor "${chain[$((i-1))]}" "${chain[$i]}"; then
      echo "[FAIL] ancestry: ${chain[$((i-1))]} -> ${chain[$i]}"
      fail=1
    fi
  done

  final="${chain[-1]}"
  for path in README.md "docs/${feature}/README.md" "docs/${feature}/CHANGELOG.md" "docs/${feature}/database.md"; do
    if ! git cat-file -e "${final}:${path}" 2>/dev/null; then
      echo "[FAIL] ${final}: missing ${path}"
      fail=1
    fi
  done

  first_line="$(git show "${final}:README.md" | head -n 1)"
  if [[ "$first_line" == "# Laravel Engineering Lab" ]]; then
    echo "[FAIL] ${final}: root README is still generic"
    fail=1
  fi
done

echo "Curricula: ${features}"
echo "Feature branches: ${branches}"
if [[ $fail -eq 0 ]]; then
  echo "Curriculum structure verification: PASS"
else
  echo "Curriculum structure verification: FAIL"
fi
exit "$fail"
