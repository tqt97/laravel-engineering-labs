# Distributed rate limit — invariant-safe

> **Level 3** · branch `feat/distributed-rate-limit/invariant-safe`

## Bài toán

nhiều app node

## Trọng tâm

Redis atomic algorithm

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/distributed-rate-limit/baseline`
- Next: `feat/distributed-rate-limit/final`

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

Mở `http://localhost:8000/labs/intermediate/distributed-rate-limit`.

## Tài liệu

- `docs/levels/level-3/distributed-rate-limit/README.md`
- `docs/levels/level-3/distributed-rate-limit/implementation-guide.md`
- `docs/levels/level-3/distributed-rate-limit/database.md`
- `docs/levels/level-3/distributed-rate-limit/deployment-guide.md`
- `docs/levels/level-3/distributed-rate-limit/review-checklist.md`

## Diff

```bash
git diff feat/distributed-rate-limit/baseline..feat/distributed-rate-limit/invariant-safe -- app config database tests resources
git diff feat/distributed-rate-limit/invariant-safe..feat/distributed-rate-limit/final -- app config database tests resources docs
```
