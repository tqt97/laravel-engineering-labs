# Multi-tenant noisy neighbor — invariant-safe

> **Level 3** · branch `feat/multi-tenant-noisy-neighbor/invariant-safe`

## Bài toán

tenant lớn chiếm resource

## Trọng tâm

quota, queue/db isolation

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/multi-tenant-noisy-neighbor/baseline`
- Next: `feat/multi-tenant-noisy-neighbor/final`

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

Mở `http://localhost:8000/labs/intermediate/multi-tenant-noisy-neighbor`.

## Tài liệu

- `docs/levels/level-3/multi-tenant-noisy-neighbor/README.md`
- `docs/levels/level-3/multi-tenant-noisy-neighbor/implementation-guide.md`
- `docs/levels/level-3/multi-tenant-noisy-neighbor/database.md`
- `docs/levels/level-3/multi-tenant-noisy-neighbor/deployment-guide.md`
- `docs/levels/level-3/multi-tenant-noisy-neighbor/review-checklist.md`

## Diff

```bash
git diff feat/multi-tenant-noisy-neighbor/baseline..feat/multi-tenant-noisy-neighbor/invariant-safe -- app config database tests resources
git diff feat/multi-tenant-noisy-neighbor/invariant-safe..feat/multi-tenant-noisy-neighbor/final -- app config database tests resources docs
```
