# Abandoned cart reminder — invariant-safe

> **Level 2** · branch `feat/abandoned-cart-reminder/invariant-safe`

## Bài toán

gửi đúng một lần theo window

## Trọng tâm

scheduler, idempotency, notification

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/abandoned-cart-reminder/baseline`
- Next: `feat/abandoned-cart-reminder/final`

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

Mở `http://localhost:8000/labs/intermediate/abandoned-cart-reminder`.

## Tài liệu

- `docs/levels/level-2/abandoned-cart-reminder/README.md`
- `docs/levels/level-2/abandoned-cart-reminder/implementation-guide.md`
- `docs/levels/level-2/abandoned-cart-reminder/database.md`
- `docs/levels/level-2/abandoned-cart-reminder/deployment-guide.md`
- `docs/levels/level-2/abandoned-cart-reminder/review-checklist.md`

## Diff

```bash
git diff feat/abandoned-cart-reminder/baseline..feat/abandoned-cart-reminder/invariant-safe -- app config database tests resources
git diff feat/abandoned-cart-reminder/invariant-safe..feat/abandoned-cart-reminder/final -- app config database tests resources docs
```
