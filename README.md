# Poison queue message — final

> **Level 3** · branch `feat/poison-queue-message/final`

## Bài toán

job fail vô hạn

## Trọng tâm

bounded retry, DLQ/failed_jobs

## Phase hiện tại

`final` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/poison-queue-message/invariant-safe`
- Next: `main portal integration`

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

Mở `http://localhost:8000/labs/intermediate/poison-queue-message`.

## Tài liệu

- `docs/levels/level-3/poison-queue-message/README.md`
- `docs/levels/level-3/poison-queue-message/implementation-guide.md`
- `docs/levels/level-3/poison-queue-message/database.md`
- `docs/levels/level-3/poison-queue-message/deployment-guide.md`
- `docs/levels/level-3/poison-queue-message/review-checklist.md`

## Diff

```bash
git diff feat/poison-queue-message/baseline..feat/poison-queue-message/invariant-safe -- app config database tests resources
git diff feat/poison-queue-message/invariant-safe..feat/poison-queue-message/final -- app config database tests resources docs
```
