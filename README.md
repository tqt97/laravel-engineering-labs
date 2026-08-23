# Tax calculation — invariant-safe

> **Level 2** · branch `feat/tax-calculation/invariant-safe`

## Bài toán

rule theo vùng/loại hàng

## Trọng tâm

Strategy, Specification

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/tax-calculation/baseline`
- Next: `feat/tax-calculation/final`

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

Mở `http://localhost:8000/labs/intermediate/tax-calculation`.

## Tài liệu

- `docs/levels/level-2/tax-calculation/README.md`
- `docs/levels/level-2/tax-calculation/implementation-guide.md`
- `docs/levels/level-2/tax-calculation/database.md`
- `docs/levels/level-2/tax-calculation/deployment-guide.md`
- `docs/levels/level-2/tax-calculation/review-checklist.md`

## Diff

```bash
git diff feat/tax-calculation/baseline..feat/tax-calculation/invariant-safe -- app config database tests resources
git diff feat/tax-calculation/invariant-safe..feat/tax-calculation/final -- app config database tests resources docs
```
