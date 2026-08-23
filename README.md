# Gift card balance — invariant-safe

> **Level 2** · branch `feat/gift-card-balance/invariant-safe`

## Bài toán

concurrent spend

## Trọng tâm

ledger, locking, integer money

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/gift-card-balance/baseline`
- Next: `feat/gift-card-balance/final`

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

Mở `http://localhost:8000/labs/intermediate/gift-card-balance`.

## Tài liệu

- `docs/levels/level-2/gift-card-balance/README.md`
- `docs/levels/level-2/gift-card-balance/implementation-guide.md`
- `docs/levels/level-2/gift-card-balance/database.md`
- `docs/levels/level-2/gift-card-balance/deployment-guide.md`
- `docs/levels/level-2/gift-card-balance/review-checklist.md`

## Diff

```bash
git diff feat/gift-card-balance/baseline..feat/gift-card-balance/invariant-safe -- app config database tests resources
git diff feat/gift-card-balance/invariant-safe..feat/gift-card-balance/final -- app config database tests resources docs
```
