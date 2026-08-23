# Maintenance banner — invariant-safe

> **Level 1** · branch `feat/maintenance-banner/invariant-safe`

## Bài toán

schedule + audience

## Trọng tâm

Feature flag, time window

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/maintenance-banner/baseline`
- Next: `feat/maintenance-banner/final`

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

Mở `http://localhost:8000/labs/intermediate/maintenance-banner`.

## Tài liệu

- `docs/levels/level-1/maintenance-banner/README.md`
- `docs/levels/level-1/maintenance-banner/implementation-guide.md`
- `docs/levels/level-1/maintenance-banner/database.md`
- `docs/levels/level-1/maintenance-banner/deployment-guide.md`
- `docs/levels/level-1/maintenance-banner/review-checklist.md`

## Diff

```bash
git diff feat/maintenance-banner/baseline..feat/maintenance-banner/invariant-safe -- app config database tests resources
git diff feat/maintenance-banner/invariant-safe..feat/maintenance-banner/final -- app config database tests resources docs
```
