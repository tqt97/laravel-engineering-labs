# BFF cho web/mobile — invariant-safe

> **Level 4** · branch `feat/bff-cho-web-mobile/invariant-safe`

## Bài toán

payload/use case khác nhau

## Trọng tâm

API composition, boundary

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/bff-cho-web-mobile/baseline`
- Next: `feat/bff-cho-web-mobile/final`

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

Mở `http://localhost:8000/labs/intermediate/bff-cho-web-mobile`.

## Tài liệu

- `docs/levels/level-4/bff-cho-web-mobile/README.md`
- `docs/levels/level-4/bff-cho-web-mobile/implementation-guide.md`
- `docs/levels/level-4/bff-cho-web-mobile/database.md`
- `docs/levels/level-4/bff-cho-web-mobile/deployment-guide.md`
- `docs/levels/level-4/bff-cho-web-mobile/review-checklist.md`

## Diff

```bash
git diff feat/bff-cho-web-mobile/baseline..feat/bff-cho-web-mobile/invariant-safe -- app config database tests resources
git diff feat/bff-cho-web-mobile/invariant-safe..feat/bff-cho-web-mobile/final -- app config database tests resources docs
```
