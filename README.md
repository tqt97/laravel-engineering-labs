# Retry storm — baseline

> **Level 3** · branch `feat/retry-storm/baseline`

## Bài toán

provider down, mọi worker retry

## Trọng tâm

jitter, backoff, circuit breaker

## Phase hiện tại

`baseline` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `main shared runtime`
- Next: `feat/retry-storm/invariant-safe`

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

Mở `http://localhost:8000/labs/intermediate/retry-storm`.

## Tài liệu

- `docs/levels/level-3/retry-storm/README.md`
- `docs/levels/level-3/retry-storm/implementation-guide.md`
- `docs/levels/level-3/retry-storm/database.md`
- `docs/levels/level-3/retry-storm/deployment-guide.md`
- `docs/levels/level-3/retry-storm/review-checklist.md`

## Diff

```bash
git diff feat/retry-storm/baseline..feat/retry-storm/invariant-safe -- app config database tests resources
git diff feat/retry-storm/invariant-safe..feat/retry-storm/final -- app config database tests resources docs
```
