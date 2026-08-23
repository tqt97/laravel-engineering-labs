# Return/refund workflow — invariant-safe

> **Level 2** · branch `feat/return-refund-workflow/invariant-safe`

## Bài toán

partial return/refund

## Trọng tâm

State machine, money, idempotency

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/return-refund-workflow/baseline`
- Next: `feat/return-refund-workflow/final`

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

Mở `http://localhost:8000/labs/intermediate/return-refund-workflow`.

## Tài liệu

- `docs/levels/level-2/return-refund-workflow/README.md`
- `docs/levels/level-2/return-refund-workflow/implementation-guide.md`
- `docs/levels/level-2/return-refund-workflow/database.md`
- `docs/levels/level-2/return-refund-workflow/deployment-guide.md`
- `docs/levels/level-2/return-refund-workflow/review-checklist.md`

## Diff

```bash
git diff feat/return-refund-workflow/baseline..feat/return-refund-workflow/invariant-safe -- app config database tests resources
git diff feat/return-refund-workflow/invariant-safe..feat/return-refund-workflow/final -- app config database tests resources docs
```
