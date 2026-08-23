# Category tree — final

> **Level 1** · branch `feat/category-tree/final`

## Bài toán

parent/child/cycle

## Trọng tâm

tree invariant, recursive query

## Phase hiện tại

`final` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/category-tree/invariant-safe`
- Next: `main portal integration`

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

Mở `http://localhost:8000/labs/intermediate/category-tree`.

## Tài liệu

- `docs/levels/level-1/category-tree/README.md`
- `docs/levels/level-1/category-tree/implementation-guide.md`
- `docs/levels/level-1/category-tree/database.md`
- `docs/levels/level-1/category-tree/deployment-guide.md`
- `docs/levels/level-1/category-tree/review-checklist.md`

## Diff

```bash
git diff feat/category-tree/baseline..feat/category-tree/invariant-safe -- app config database tests resources
git diff feat/category-tree/invariant-safe..feat/category-tree/final -- app config database tests resources docs
```
