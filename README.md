# Loyalty points — final

> **Level 2** · branch `feat/loyalty-points/final`

## Bài toán

earn/redeem/expire

## Trọng tâm

ledger, expiry policy

## Phase hiện tại

`final` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/loyalty-points/invariant-safe`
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

Mở `http://localhost:8000/labs/intermediate/loyalty-points`.

## Tài liệu

- `docs/levels/level-2/loyalty-points/README.md`
- `docs/levels/level-2/loyalty-points/implementation-guide.md`
- `docs/levels/level-2/loyalty-points/database.md`
- `docs/levels/level-2/loyalty-points/deployment-guide.md`
- `docs/levels/level-2/loyalty-points/review-checklist.md`

## Diff

```bash
git diff feat/loyalty-points/baseline..feat/loyalty-points/invariant-safe -- app config database tests resources
git diff feat/loyalty-points/invariant-safe..feat/loyalty-points/final -- app config database tests resources docs
```
