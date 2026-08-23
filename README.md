# Guest cart → user cart — invariant-safe

> **Level 2** · branch `feat/guest-cart-user-cart/invariant-safe`

## Bài toán

login rồi merge giỏ

## Trọng tâm

merge policy, conflict resolution

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/guest-cart-user-cart/baseline`
- Next: `feat/guest-cart-user-cart/final`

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

Mở `http://localhost:8000/labs/intermediate/guest-cart-user-cart`.

## Tài liệu

- `docs/levels/level-2/guest-cart-user-cart/README.md`
- `docs/levels/level-2/guest-cart-user-cart/implementation-guide.md`
- `docs/levels/level-2/guest-cart-user-cart/database.md`
- `docs/levels/level-2/guest-cart-user-cart/deployment-guide.md`
- `docs/levels/level-2/guest-cart-user-cart/review-checklist.md`

## Diff

```bash
git diff feat/guest-cart-user-cart/baseline..feat/guest-cart-user-cart/invariant-safe -- app config database tests resources
git diff feat/guest-cart-user-cart/invariant-safe..feat/guest-cart-user-cart/final -- app config database tests resources docs
```
