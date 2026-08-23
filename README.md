# Data partitioning — invariant-safe

> **Level 4** · branch `feat/data-partitioning/invariant-safe`

## Bài toán

table quá lớn

## Trọng tâm

partition key, hot partition

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/data-partitioning/baseline`
- Next: `feat/data-partitioning/final`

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

Mở `http://localhost:8000/labs/intermediate/data-partitioning`.

## Tài liệu

- `docs/levels/level-4/data-partitioning/README.md`
- `docs/levels/level-4/data-partitioning/implementation-guide.md`
- `docs/levels/level-4/data-partitioning/database.md`
- `docs/levels/level-4/data-partitioning/deployment-guide.md`
- `docs/levels/level-4/data-partitioning/review-checklist.md`

## Diff

```bash
git diff feat/data-partitioning/baseline..feat/data-partitioning/invariant-safe -- app config database tests resources
git diff feat/data-partitioning/invariant-safe..feat/data-partitioning/final -- app config database tests resources docs
```
