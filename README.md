# Split shipment — invariant-safe

> **Level 2** · branch `feat/split-shipment/invariant-safe`

## Bài toán

một order nhiều shipment

## Trọng tâm

aggregate decomposition, state

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/split-shipment/baseline`
- Next: `feat/split-shipment/final`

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

Mở `http://localhost:8000/labs/intermediate/split-shipment`.

## Tài liệu

- `docs/levels/level-2/split-shipment/README.md`
- `docs/levels/level-2/split-shipment/implementation-guide.md`
- `docs/levels/level-2/split-shipment/database.md`
- `docs/levels/level-2/split-shipment/deployment-guide.md`
- `docs/levels/level-2/split-shipment/review-checklist.md`

## Diff

```bash
git diff feat/split-shipment/baseline..feat/split-shipment/invariant-safe -- app config database tests resources
git diff feat/split-shipment/invariant-safe..feat/split-shipment/final -- app config database tests resources docs
```
