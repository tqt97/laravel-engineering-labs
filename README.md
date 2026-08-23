# Cross-module transaction — invariant-safe

> **Level 4** · branch `feat/cross-module-transaction/invariant-safe`

## Bài toán

modular monolith vẫn cần atomicity

## Trọng tâm

module API, transaction ownership

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/cross-module-transaction/baseline`
- Next: `feat/cross-module-transaction/final`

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

Mở `http://localhost:8000/labs/intermediate/cross-module-transaction`.

## Tài liệu

- `docs/levels/level-4/cross-module-transaction/README.md`
- `docs/levels/level-4/cross-module-transaction/implementation-guide.md`
- `docs/levels/level-4/cross-module-transaction/database.md`
- `docs/levels/level-4/cross-module-transaction/deployment-guide.md`
- `docs/levels/level-4/cross-module-transaction/review-checklist.md`

## Diff

```bash
git diff feat/cross-module-transaction/baseline..feat/cross-module-transaction/invariant-safe -- app config database tests resources
git diff feat/cross-module-transaction/invariant-safe..feat/cross-module-transaction/final -- app config database tests resources docs
```
