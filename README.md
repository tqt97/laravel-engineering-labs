# API key rotation — invariant-safe

> **Level 2** · branch `feat/api-key-rotation/invariant-safe`

## Bài toán

old/new key overlap

## Trọng tâm

key lifecycle, grace window

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/api-key-rotation/baseline`
- Next: `feat/api-key-rotation/final`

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

Mở `http://localhost:8000/labs/intermediate/api-key-rotation`.

## Tài liệu

- `docs/levels/level-2/api-key-rotation/README.md`
- `docs/levels/level-2/api-key-rotation/implementation-guide.md`
- `docs/levels/level-2/api-key-rotation/database.md`
- `docs/levels/level-2/api-key-rotation/deployment-guide.md`
- `docs/levels/level-2/api-key-rotation/review-checklist.md`

## Diff

```bash
git diff feat/api-key-rotation/baseline..feat/api-key-rotation/invariant-safe -- app config database tests resources
git diff feat/api-key-rotation/invariant-safe..feat/api-key-rotation/final -- app config database tests resources docs
```
