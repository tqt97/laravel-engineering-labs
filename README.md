# Scheduled job dedupe — invariant-safe

> **Level 2** · branch `feat/scheduled-job-dedupe/invariant-safe`

## Bài toán

cron nhiều node

## Trọng tâm

lock, idempotent command

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/scheduled-job-dedupe/baseline`
- Next: `feat/scheduled-job-dedupe/final`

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

Mở `http://localhost:8000/labs/intermediate/scheduled-job-dedupe`.

## Tài liệu

- `docs/levels/level-2/scheduled-job-dedupe/README.md`
- `docs/levels/level-2/scheduled-job-dedupe/implementation-guide.md`
- `docs/levels/level-2/scheduled-job-dedupe/database.md`
- `docs/levels/level-2/scheduled-job-dedupe/deployment-guide.md`
- `docs/levels/level-2/scheduled-job-dedupe/review-checklist.md`

## Diff

```bash
git diff feat/scheduled-job-dedupe/baseline..feat/scheduled-job-dedupe/invariant-safe -- app config database tests resources
git diff feat/scheduled-job-dedupe/invariant-safe..feat/scheduled-job-dedupe/final -- app config database tests resources docs
```
