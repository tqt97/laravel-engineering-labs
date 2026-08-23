# Bulkhead isolation — invariant-safe

> **Level 3** · branch `feat/bulkhead-isolation/invariant-safe`

## Bài toán

API A chậm kéo sập API B

## Trọng tâm

concurrency pool isolation

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/bulkhead-isolation/baseline`
- Next: `feat/bulkhead-isolation/final`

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

Mở `http://localhost:8000/labs/intermediate/bulkhead-isolation`.

## Tài liệu

- `docs/levels/level-3/bulkhead-isolation/README.md`
- `docs/levels/level-3/bulkhead-isolation/implementation-guide.md`
- `docs/levels/level-3/bulkhead-isolation/database.md`
- `docs/levels/level-3/bulkhead-isolation/deployment-guide.md`
- `docs/levels/level-3/bulkhead-isolation/review-checklist.md`

## Diff

```bash
git diff feat/bulkhead-isolation/baseline..feat/bulkhead-isolation/invariant-safe -- app config database tests resources
git diff feat/bulkhead-isolation/invariant-safe..feat/bulkhead-isolation/final -- app config database tests resources docs
```
