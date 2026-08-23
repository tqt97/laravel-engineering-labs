# Lease + fencing token — invariant-safe

> **Level 3** · branch `feat/lease-plus-fencing-token/invariant-safe`

## Bài toán

lock hết hạn nhưng worker cũ vẫn chạy

## Trọng tâm

fencing token

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/lease-plus-fencing-token/baseline`
- Next: `feat/lease-plus-fencing-token/final`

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

Mở `http://localhost:8000/labs/intermediate/lease-plus-fencing-token`.

## Tài liệu

- `docs/levels/level-3/lease-plus-fencing-token/README.md`
- `docs/levels/level-3/lease-plus-fencing-token/implementation-guide.md`
- `docs/levels/level-3/lease-plus-fencing-token/database.md`
- `docs/levels/level-3/lease-plus-fencing-token/deployment-guide.md`
- `docs/levels/level-3/lease-plus-fencing-token/review-checklist.md`

## Diff

```bash
git diff feat/lease-plus-fencing-token/baseline..feat/lease-plus-fencing-token/invariant-safe -- app config database tests resources
git diff feat/lease-plus-fencing-token/invariant-safe..feat/lease-plus-fencing-token/final -- app config database tests resources docs
```
