# Saga timeout — baseline

> **Level 3** · branch `feat/saga-timeout/baseline`

## Bài toán

step không bao giờ trả lời

## Trọng tâm

timeout, compensation

## Phase hiện tại

`baseline` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `main shared runtime`
- Next: `feat/saga-timeout/invariant-safe`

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

Mở `http://localhost:8000/labs/intermediate/saga-timeout`.

## Tài liệu

- `docs/levels/level-3/saga-timeout/README.md`
- `docs/levels/level-3/saga-timeout/implementation-guide.md`
- `docs/levels/level-3/saga-timeout/database.md`
- `docs/levels/level-3/saga-timeout/deployment-guide.md`
- `docs/levels/level-3/saga-timeout/review-checklist.md`

## Diff

```bash
git diff feat/saga-timeout/baseline..feat/saga-timeout/invariant-safe -- app config database tests resources
git diff feat/saga-timeout/invariant-safe..feat/saga-timeout/final -- app config database tests resources docs
```
