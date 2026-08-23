# Outbox cleanup — invariant-safe

> **Level 3** · branch `feat/outbox-cleanup/invariant-safe`

## Bài toán

outbox tăng vô hạn

## Trọng tâm

retention, partition/archival

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/outbox-cleanup/baseline`
- Next: `feat/outbox-cleanup/final`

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

Mở `http://localhost:8000/labs/intermediate/outbox-cleanup`.

## Tài liệu

- `docs/levels/level-3/outbox-cleanup/README.md`
- `docs/levels/level-3/outbox-cleanup/implementation-guide.md`
- `docs/levels/level-3/outbox-cleanup/database.md`
- `docs/levels/level-3/outbox-cleanup/deployment-guide.md`
- `docs/levels/level-3/outbox-cleanup/review-checklist.md`

## Diff

```bash
git diff feat/outbox-cleanup/baseline..feat/outbox-cleanup/invariant-safe -- app config database tests resources
git diff feat/outbox-cleanup/invariant-safe..feat/outbox-cleanup/final -- app config database tests resources docs
```
