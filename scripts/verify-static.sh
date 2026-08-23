#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

printf '== PHP syntax ==\n'
find app tests database bootstrap config routes -type f -name '*.php' -print0 | xargs -0 -n1 php -l

printf '\n== Git worktree ==\n'
if [ -n "$(git status --short)" ]; then
  git status --short
  exit 1
fi

printf '\n== Notification branch ancestry ==\n'
branches=(
  main
  feat/notification/slack-baseline
  feat/notification/chatwork-naive
  feat/notification/strategy
  feat/notification/factory
  feat/notification/container
  feat/notification/registry
  feat/notification/multi-channel
  feat/notification/routing
  feat/notification/delivery-policy
  feat/notification/queue
  feat/notification/partial-failure
  feat/notification/per-channel-job
  feat/notification/idempotency
  feat/notification/observability
  feat/notification/final
)
for ((i=0; i<${#branches[@]}-1; i++)); do
  git merge-base --is-ancestor "${branches[$i]}" "${branches[$((i+1))]}"
  printf 'PASS %s -> %s\n' "${branches[$i]}" "${branches[$((i+1))]}"
done
