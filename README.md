# Tagging bài viết — invariant-safe

> **Level 1** · branch `feat/tagging-bai-viet/invariant-safe`

## Bài toán

duplicate pivot/tag normalization

## Trọng tâm

many-to-many, unique pivot

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/tagging-bai-viet/baseline`
- Next: `feat/tagging-bai-viet/final`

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
