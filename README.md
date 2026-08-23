# Event seat reservation — invariant-safe

> **Level 2** · branch `feat/event-seat-reservation/invariant-safe`

## Bài toán

giữ ghế có TTL

## Trọng tâm

reservation, unique/expiry

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/event-seat-reservation/baseline`
- Next: `feat/event-seat-reservation/final`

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

Mở `http://localhost:8000/labs/intermediate/event-seat-reservation`.

## Tài liệu

- `docs/levels/level-2/event-seat-reservation/README.md`
- `docs/levels/level-2/event-seat-reservation/implementation-guide.md`
- `docs/levels/level-2/event-seat-reservation/database.md`
- `docs/levels/level-2/event-seat-reservation/deployment-guide.md`
- `docs/levels/level-2/event-seat-reservation/review-checklist.md`

## Diff

```bash
git diff feat/event-seat-reservation/baseline..feat/event-seat-reservation/invariant-safe -- app config database tests resources
git diff feat/event-seat-reservation/invariant-safe..feat/event-seat-reservation/final -- app config database tests resources docs
```
