# Optimistic vs pessimistic — baseline

> **Level 3** · branch `feat/optimistic-vs-pessimistic/baseline`

## Bài toán

contention thay đổi theo workload

## Trọng tâm

versioning, lock trade-off

## Phase hiện tại

`baseline` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `main shared runtime`
- Next: `feat/optimistic-vs-pessimistic/invariant-safe`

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

Mở `http://localhost:8000/labs/intermediate/optimistic-vs-pessimistic`.

## Tài liệu

- `docs/levels/level-3/optimistic-vs-pessimistic/README.md`
- `docs/levels/level-3/optimistic-vs-pessimistic/implementation-guide.md`
- `docs/levels/level-3/optimistic-vs-pessimistic/database.md`
- `docs/levels/level-3/optimistic-vs-pessimistic/deployment-guide.md`
- `docs/levels/level-3/optimistic-vs-pessimistic/review-checklist.md`

## Diff

```bash
git diff feat/optimistic-vs-pessimistic/baseline..feat/optimistic-vs-pessimistic/invariant-safe -- app config database tests resources
git diff feat/optimistic-vs-pessimistic/invariant-safe..feat/optimistic-vs-pessimistic/final -- app config database tests resources docs
```
