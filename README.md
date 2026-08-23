# Store credit — invariant-safe

> **Level 2** · branch `feat/store-credit/invariant-safe`

## Bài toán

credit/debit/audit

## Trọng tâm

append-only ledger, reconciliation

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/store-credit/baseline`
- Next: `feat/store-credit/final`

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

Mở `http://localhost:8000/labs/intermediate/store-credit`.

## Tài liệu

- `docs/levels/level-2/store-credit/README.md`
- `docs/levels/level-2/store-credit/implementation-guide.md`
- `docs/levels/level-2/store-credit/database.md`
- `docs/levels/level-2/store-credit/deployment-guide.md`
- `docs/levels/level-2/store-credit/review-checklist.md`

## Diff

```bash
git diff feat/store-credit/baseline..feat/store-credit/invariant-safe -- app config database tests resources
git diff feat/store-credit/invariant-safe..feat/store-credit/final -- app config database tests resources docs
```
