# Recently viewed — invariant-safe

> **Level 1** · branch `feat/recently-viewed/invariant-safe`

## Bài toán

giới hạn N item/user

## Trọng tâm

ordered set, retention

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/recently-viewed/baseline`
- Next: `feat/recently-viewed/final`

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

Mở `http://localhost:8000/labs/intermediate/recently-viewed`.

## Tài liệu

- `docs/levels/level-1/recently-viewed/README.md`
- `docs/levels/level-1/recently-viewed/implementation-guide.md`
- `docs/levels/level-1/recently-viewed/database.md`
- `docs/levels/level-1/recently-viewed/deployment-guide.md`
- `docs/levels/level-1/recently-viewed/review-checklist.md`

## Diff

```bash
git diff feat/recently-viewed/baseline..feat/recently-viewed/invariant-safe -- app config database tests resources
git diff feat/recently-viewed/invariant-safe..feat/recently-viewed/final -- app config database tests resources docs
```
