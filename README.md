# Warehouse allocation — baseline

> **Level 2** · branch `feat/warehouse-allocation/baseline`

## Bài toán

chọn kho phù hợp

## Trọng tâm

Strategy, Specification

## Phase hiện tại

`baseline` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `main shared runtime`
- Next: `feat/warehouse-allocation/invariant-safe`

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

Mở `http://localhost:8000/labs/intermediate/warehouse-allocation`.

## Tài liệu

- `docs/levels/level-2/warehouse-allocation/README.md`
- `docs/levels/level-2/warehouse-allocation/implementation-guide.md`
- `docs/levels/level-2/warehouse-allocation/database.md`
- `docs/levels/level-2/warehouse-allocation/deployment-guide.md`
- `docs/levels/level-2/warehouse-allocation/review-checklist.md`

## Diff

```bash
git diff feat/warehouse-allocation/baseline..feat/warehouse-allocation/invariant-safe -- app config database tests resources
git diff feat/warehouse-allocation/invariant-safe..feat/warehouse-allocation/final -- app config database tests resources docs
```
