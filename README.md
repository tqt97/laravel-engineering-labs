# Webhook key rotation — baseline

> **Level 3** · branch `feat/webhook-key-rotation/baseline`

## Bài toán

sender đổi signing secret

## Trọng tâm

multiple key verification window

## Phase hiện tại

`baseline` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `main shared runtime`
- Next: `feat/webhook-key-rotation/invariant-safe`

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

Mở `http://localhost:8000/labs/intermediate/webhook-key-rotation`.

## Tài liệu

- `docs/levels/level-3/webhook-key-rotation/README.md`
- `docs/levels/level-3/webhook-key-rotation/implementation-guide.md`
- `docs/levels/level-3/webhook-key-rotation/database.md`
- `docs/levels/level-3/webhook-key-rotation/deployment-guide.md`
- `docs/levels/level-3/webhook-key-rotation/review-checklist.md`

## Diff

```bash
git diff feat/webhook-key-rotation/baseline..feat/webhook-key-rotation/invariant-safe -- app config database tests resources
git diff feat/webhook-key-rotation/invariant-safe..feat/webhook-key-rotation/final -- app config database tests resources docs
```
