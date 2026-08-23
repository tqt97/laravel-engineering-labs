# Per-tenant invoice number — final

> **Level 2** · branch `feat/per-tenant-invoice-number/final`

## Bài toán

unique theo tenant/year

## Trọng tâm

sequence, composite unique

## Phase hiện tại

`final` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/per-tenant-invoice-number/invariant-safe`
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

Mở `http://localhost:8000/labs/intermediate/per-tenant-invoice-number`.

## Tài liệu

- `docs/levels/level-2/per-tenant-invoice-number/README.md`
- `docs/levels/level-2/per-tenant-invoice-number/implementation-guide.md`
- `docs/levels/level-2/per-tenant-invoice-number/database.md`
- `docs/levels/level-2/per-tenant-invoice-number/deployment-guide.md`
- `docs/levels/level-2/per-tenant-invoice-number/review-checklist.md`

## Diff

```bash
git diff feat/per-tenant-invoice-number/baseline..feat/per-tenant-invoice-number/invariant-safe -- app config database tests resources
git diff feat/per-tenant-invoice-number/invariant-safe..feat/per-tenant-invoice-number/final -- app config database tests resources docs
```
