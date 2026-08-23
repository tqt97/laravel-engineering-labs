# Trace propagation — invariant-safe

> **Level 4** · branch `feat/trace-propagation/invariant-safe`

## Bài toán

request → queue → external API

## Trọng tâm

correlation/trace context

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/trace-propagation/baseline`
- Next: `feat/trace-propagation/final`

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

Mở `http://localhost:8000/labs/intermediate/trace-propagation`.

## Tài liệu

- `docs/levels/level-4/trace-propagation/README.md`
- `docs/levels/level-4/trace-propagation/implementation-guide.md`
- `docs/levels/level-4/trace-propagation/database.md`
- `docs/levels/level-4/trace-propagation/deployment-guide.md`
- `docs/levels/level-4/trace-propagation/review-checklist.md`

## Diff

```bash
git diff feat/trace-propagation/baseline..feat/trace-propagation/invariant-safe -- app config database tests resources
git diff feat/trace-propagation/invariant-safe..feat/trace-propagation/final -- app config database tests resources docs
```
