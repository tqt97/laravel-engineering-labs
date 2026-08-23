# Deadlock reproduction — baseline

> **Level 3** · branch `feat/deadlock-reproduction/baseline`

## Bài toán

hai transaction lock ngược thứ tự

## Trọng tâm

lock ordering, deadlock retry

## Phase hiện tại

`baseline` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `main shared runtime`
- Next: `feat/deadlock-reproduction/invariant-safe`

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

Mở `http://localhost:8000/labs/intermediate/deadlock-reproduction`.

## Tài liệu

- `docs/levels/level-3/deadlock-reproduction/README.md`
- `docs/levels/level-3/deadlock-reproduction/implementation-guide.md`
- `docs/levels/level-3/deadlock-reproduction/database.md`
- `docs/levels/level-3/deadlock-reproduction/deployment-guide.md`
- `docs/levels/level-3/deadlock-reproduction/review-checklist.md`

## Diff

```bash
git diff feat/deadlock-reproduction/baseline..feat/deadlock-reproduction/invariant-safe -- app config database tests resources
git diff feat/deadlock-reproduction/invariant-safe..feat/deadlock-reproduction/final -- app config database tests resources docs
```
