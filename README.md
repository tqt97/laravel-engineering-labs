# Scheduled publish — baseline

> **Level 2** · branch `feat/scheduled-publish/baseline`

## Bài toán

worker chạy lặp không publish lại

## Trọng tâm

scheduler idempotency

## Phase hiện tại

`baseline` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `main shared runtime`
- Next: `feat/scheduled-publish/invariant-safe`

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

Mở `http://localhost:8000/labs/intermediate/scheduled-publish`.

## Tài liệu

- `docs/levels/level-2/scheduled-publish/README.md`
- `docs/levels/level-2/scheduled-publish/implementation-guide.md`
- `docs/levels/level-2/scheduled-publish/database.md`
- `docs/levels/level-2/scheduled-publish/deployment-guide.md`
- `docs/levels/level-2/scheduled-publish/review-checklist.md`

## Diff

```bash
git diff feat/scheduled-publish/baseline..feat/scheduled-publish/invariant-safe -- app config database tests resources
git diff feat/scheduled-publish/invariant-safe..feat/scheduled-publish/final -- app config database tests resources docs
```
