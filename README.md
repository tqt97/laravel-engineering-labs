# Flash sale stock — invariant-safe

> **Level 2** · branch `feat/flash-sale-stock/invariant-safe`

## Bài toán

hàng ít/request lớn

## Trọng tâm

atomic update, lock, contention

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/flash-sale-stock/baseline`
- Next: `feat/flash-sale-stock/final`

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

Mở `http://localhost:8000/labs/intermediate/flash-sale-stock`.

## Tài liệu

- `docs/levels/level-2/flash-sale-stock/README.md`
- `docs/levels/level-2/flash-sale-stock/implementation-guide.md`
- `docs/levels/level-2/flash-sale-stock/database.md`
- `docs/levels/level-2/flash-sale-stock/deployment-guide.md`
- `docs/levels/level-2/flash-sale-stock/review-checklist.md`

## Diff

```bash
git diff feat/flash-sale-stock/baseline..feat/flash-sale-stock/invariant-safe -- app config database tests resources
git diff feat/flash-sale-stock/invariant-safe..feat/flash-sale-stock/final -- app config database tests resources docs
```
