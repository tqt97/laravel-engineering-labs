# Lock timeout — invariant-safe

> **Level 3** · branch `feat/lock-timeout/invariant-safe`

## Bài toán

transaction giữ lock quá lâu

## Trọng tâm

timeout budget, rollback

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/lock-timeout/baseline`
- Next: `feat/lock-timeout/final`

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

Mở `http://localhost:8000/labs/intermediate/lock-timeout`.

## Tài liệu

- `docs/levels/level-3/lock-timeout/README.md`
- `docs/levels/level-3/lock-timeout/implementation-guide.md`
- `docs/levels/level-3/lock-timeout/database.md`
- `docs/levels/level-3/lock-timeout/deployment-guide.md`
- `docs/levels/level-3/lock-timeout/review-checklist.md`

## Diff

```bash
git diff feat/lock-timeout/baseline..feat/lock-timeout/invariant-safe -- app config database tests resources
git diff feat/lock-timeout/invariant-safe..feat/lock-timeout/final -- app config database tests resources docs
```
