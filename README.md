# Canary config rollout — invariant-safe

> **Level 4** · branch `feat/canary-config-rollout/invariant-safe`

## Bài toán

config mới chỉ cho % traffic

## Trọng tâm

feature flag, observability

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/canary-config-rollout/baseline`
- Next: `feat/canary-config-rollout/final`

## Chạy

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

Mở `http://localhost:8000/labs/intermediate/canary-config-rollout`.

## Tài liệu

- `docs/levels/level-4/canary-config-rollout/README.md`
- `docs/levels/level-4/canary-config-rollout/implementation-guide.md`
- `docs/levels/level-4/canary-config-rollout/database.md`
- `docs/levels/level-4/canary-config-rollout/deployment-guide.md`
- `docs/levels/level-4/canary-config-rollout/review-checklist.md`

## Diff

```bash
git diff feat/canary-config-rollout/baseline..feat/canary-config-rollout/invariant-safe -- app config database tests resources
git diff feat/canary-config-rollout/invariant-safe..feat/canary-config-rollout/final -- app config database tests resources docs
```
