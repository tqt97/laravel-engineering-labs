# Saga timeout — final

> **Level 3** · branch `feat/saga-timeout/final`

## Bài toán

step không bao giờ trả lời

## Trọng tâm

timeout, compensation

## Phase hiện tại

`final` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/saga-timeout/invariant-safe`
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
