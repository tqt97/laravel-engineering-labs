# Download one-time token — invariant-safe

> **Level 1** · branch `feat/download-one-time-token/invariant-safe`

## Bài toán

link chỉ dùng một lần

## Trọng tâm

signed token, expiry, consume-once

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/download-one-time-token/baseline`
- Next: `feat/download-one-time-token/final`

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

Mở `http://localhost:8000/labs/intermediate/download-one-time-token`.

## Tài liệu

- `docs/levels/level-1/download-one-time-token/README.md`
- `docs/levels/level-1/download-one-time-token/implementation-guide.md`
- `docs/levels/level-1/download-one-time-token/database.md`
- `docs/levels/level-1/download-one-time-token/deployment-guide.md`
- `docs/levels/level-1/download-one-time-token/review-checklist.md`

## Diff

```bash
git diff feat/download-one-time-token/baseline..feat/download-one-time-token/invariant-safe -- app config database tests resources
git diff feat/download-one-time-token/invariant-safe..feat/download-one-time-token/final -- app config database tests resources docs
```
