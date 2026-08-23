# Refund idempotency — invariant-safe

> **Level 2** · branch `feat/refund-idempotency/invariant-safe`

## Bài toán

retry không refund 2 lần

## Trọng tâm

idempotency key, reconciliation

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/refund-idempotency/baseline`
- Next: `feat/refund-idempotency/final`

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

Mở `http://localhost:8000/labs/intermediate/refund-idempotency`.

## Tài liệu

- `docs/levels/level-2/refund-idempotency/README.md`
- `docs/levels/level-2/refund-idempotency/implementation-guide.md`
- `docs/levels/level-2/refund-idempotency/database.md`
- `docs/levels/level-2/refund-idempotency/deployment-guide.md`
- `docs/levels/level-2/refund-idempotency/review-checklist.md`

## Diff

```bash
git diff feat/refund-idempotency/baseline..feat/refund-idempotency/invariant-safe -- app config database tests resources
git diff feat/refund-idempotency/invariant-safe..feat/refund-idempotency/final -- app config database tests resources docs
```
