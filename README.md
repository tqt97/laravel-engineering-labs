# Feature flag lifecycle — invariant-safe

> **Level 4** · branch `feat/feature-flag-lifecycle/invariant-safe`

## Bài toán

flag cũ thành technical debt

## Trọng tâm

ownership, expiry, cleanup

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/feature-flag-lifecycle/baseline`
- Next: `feat/feature-flag-lifecycle/final`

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

Mở `http://localhost:8000/labs/intermediate/feature-flag-lifecycle`.

## Tài liệu

- `docs/levels/level-4/feature-flag-lifecycle/README.md`
- `docs/levels/level-4/feature-flag-lifecycle/implementation-guide.md`
- `docs/levels/level-4/feature-flag-lifecycle/database.md`
- `docs/levels/level-4/feature-flag-lifecycle/deployment-guide.md`
- `docs/levels/level-4/feature-flag-lifecycle/review-checklist.md`

## Diff

```bash
git diff feat/feature-flag-lifecycle/baseline..feat/feature-flag-lifecycle/invariant-safe -- app config database tests resources
git diff feat/feature-flag-lifecycle/invariant-safe..feat/feature-flag-lifecycle/final -- app config database tests resources docs
```
