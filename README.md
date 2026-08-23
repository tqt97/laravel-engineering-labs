# Wishlist — invariant-safe

> **Level 1** · branch `feat/wishlist/invariant-safe`

## Bài toán

tránh duplicate favorite

## Trọng tâm

composite unique, toggle command

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/wishlist/baseline`
- Next: `feat/wishlist/final`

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

Mở `http://localhost:8000/labs/intermediate/wishlist`.

## Tài liệu

- `docs/levels/level-1/wishlist/README.md`
- `docs/levels/level-1/wishlist/implementation-guide.md`
- `docs/levels/level-1/wishlist/database.md`
- `docs/levels/level-1/wishlist/deployment-guide.md`
- `docs/levels/level-1/wishlist/review-checklist.md`

## Diff

```bash
git diff feat/wishlist/baseline..feat/wishlist/invariant-safe -- app config database tests resources
git diff feat/wishlist/invariant-safe..feat/wishlist/final -- app config database tests resources docs
```
