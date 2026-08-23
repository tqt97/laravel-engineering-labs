# SKIP LOCKED worker — invariant-safe

> **Level 3** · branch `feat/skip-locked-worker/invariant-safe`

## Bài toán

nhiều worker lấy cùng task

## Trọng tâm

queue table, work stealing

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/skip-locked-worker/baseline`
- Next: `feat/skip-locked-worker/final`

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

Mở `http://localhost:8000/labs/intermediate/skip-locked-worker`.

## Tài liệu

- `docs/levels/level-3/skip-locked-worker/README.md`
- `docs/levels/level-3/skip-locked-worker/implementation-guide.md`
- `docs/levels/level-3/skip-locked-worker/database.md`
- `docs/levels/level-3/skip-locked-worker/deployment-guide.md`
- `docs/levels/level-3/skip-locked-worker/review-checklist.md`

## Diff

```bash
git diff feat/skip-locked-worker/baseline..feat/skip-locked-worker/invariant-safe -- app config database tests resources
git diff feat/skip-locked-worker/invariant-safe..feat/skip-locked-worker/final -- app config database tests resources docs
```
