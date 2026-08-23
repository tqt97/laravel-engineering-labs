# Tagging bài viết — baseline

> **Level 1** · branch `feat/tagging-bai-viet/baseline`

## Bài toán

duplicate pivot/tag normalization

## Trọng tâm

many-to-many, unique pivot

## Phase hiện tại

`baseline` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `main shared runtime`
- Next: `feat/tagging-bai-viet/invariant-safe`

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

Mở `http://localhost:8000/labs/intermediate/tagging-bai-viet`.

## Tài liệu

- `docs/levels/level-1/tagging-bai-viet/README.md`
- `docs/levels/level-1/tagging-bai-viet/implementation-guide.md`
- `docs/levels/level-1/tagging-bai-viet/database.md`
- `docs/levels/level-1/tagging-bai-viet/deployment-guide.md`
- `docs/levels/level-1/tagging-bai-viet/review-checklist.md`

## Diff

```bash
git diff feat/tagging-bai-viet/baseline..feat/tagging-bai-viet/invariant-safe -- app config database tests resources
git diff feat/tagging-bai-viet/invariant-safe..feat/tagging-bai-viet/final -- app config database tests resources docs
```
