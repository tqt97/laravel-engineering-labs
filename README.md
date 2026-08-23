# Queue priority — invariant-safe

> **Level 2** · branch `feat/queue-priority/invariant-safe`

## Bài toán

urgent job không bị bulk job chặn

## Trọng tâm

queue partitioning, fairness

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/queue-priority/baseline`
- Next: `feat/queue-priority/final`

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

Mở `http://localhost:8000/labs/intermediate/queue-priority`.

## Tài liệu

- `docs/levels/level-2/queue-priority/README.md`
- `docs/levels/level-2/queue-priority/implementation-guide.md`
- `docs/levels/level-2/queue-priority/database.md`
- `docs/levels/level-2/queue-priority/deployment-guide.md`
- `docs/levels/level-2/queue-priority/review-checklist.md`

## Diff

```bash
git diff feat/queue-priority/baseline..feat/queue-priority/invariant-safe -- app config database tests resources
git diff feat/queue-priority/invariant-safe..feat/queue-priority/final -- app config database tests resources docs
```
