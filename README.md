# Event-driven reservation — invariant-safe

> **Level 4** · branch `feat/event-driven-reservation/invariant-safe`

## Bài toán

order/inventory tách boundary

## Trọng tâm

events, idempotent consumer

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/event-driven-reservation/baseline`
- Next: `feat/event-driven-reservation/final`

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

Mở `http://localhost:8000/labs/intermediate/event-driven-reservation`.

## Tài liệu

- `docs/levels/level-4/event-driven-reservation/README.md`
- `docs/levels/level-4/event-driven-reservation/implementation-guide.md`
- `docs/levels/level-4/event-driven-reservation/database.md`
- `docs/levels/level-4/event-driven-reservation/deployment-guide.md`
- `docs/levels/level-4/event-driven-reservation/review-checklist.md`

## Diff

```bash
git diff feat/event-driven-reservation/baseline..feat/event-driven-reservation/invariant-safe -- app config database tests resources
git diff feat/event-driven-reservation/invariant-safe..feat/event-driven-reservation/final -- app config database tests resources docs
```
