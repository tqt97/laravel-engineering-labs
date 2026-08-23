# Adaptive backpressure — invariant-safe

> **Level 3** · branch `feat/adaptive-backpressure/invariant-safe`

## Bài toán

downstream chậm

## Trọng tâm

admission control, concurrency limit

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/adaptive-backpressure/baseline`
- Next: `feat/adaptive-backpressure/final`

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

Mở `http://localhost:8000/labs/intermediate/adaptive-backpressure`.

## Tài liệu

- `docs/levels/level-3/adaptive-backpressure/README.md`
- `docs/levels/level-3/adaptive-backpressure/implementation-guide.md`
- `docs/levels/level-3/adaptive-backpressure/database.md`
- `docs/levels/level-3/adaptive-backpressure/deployment-guide.md`
- `docs/levels/level-3/adaptive-backpressure/review-checklist.md`

## Diff

```bash
git diff feat/adaptive-backpressure/baseline..feat/adaptive-backpressure/invariant-safe -- app config database tests resources
git diff feat/adaptive-backpressure/invariant-safe..feat/adaptive-backpressure/final -- app config database tests resources docs
```
