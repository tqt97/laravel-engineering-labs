# User locale — baseline

> **Level 1** · branch `feat/user-locale/baseline`

## Bài toán

fallback locale

## Trọng tâm

Strategy/config fallback

## Phase hiện tại

`baseline` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `main shared runtime`
- Next: `feat/user-locale/invariant-safe`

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

Mở `http://localhost:8000/labs/intermediate/user-locale`.

## Tài liệu

- `docs/levels/level-1/user-locale/README.md`
- `docs/levels/level-1/user-locale/implementation-guide.md`
- `docs/levels/level-1/user-locale/database.md`
- `docs/levels/level-1/user-locale/deployment-guide.md`
- `docs/levels/level-1/user-locale/review-checklist.md`

## Diff

```bash
git diff feat/user-locale/baseline..feat/user-locale/invariant-safe -- app config database tests resources
git diff feat/user-locale/invariant-safe..feat/user-locale/final -- app config database tests resources docs
```
