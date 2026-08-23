# Stale-while-revalidate — invariant-safe

> **Level 3** · branch `feat/stale-while-revalidate/invariant-safe`

## Bài toán

tránh stampede

## Trọng tâm

stale serving, async refresh

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/stale-while-revalidate/baseline`
- Next: `feat/stale-while-revalidate/final`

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

Mở `http://localhost:8000/labs/intermediate/stale-while-revalidate`.

## Tài liệu

- `docs/levels/level-3/stale-while-revalidate/README.md`
- `docs/levels/level-3/stale-while-revalidate/implementation-guide.md`
- `docs/levels/level-3/stale-while-revalidate/database.md`
- `docs/levels/level-3/stale-while-revalidate/deployment-guide.md`
- `docs/levels/level-3/stale-while-revalidate/review-checklist.md`

## Diff

```bash
git diff feat/stale-while-revalidate/baseline..feat/stale-while-revalidate/invariant-safe -- app config database tests resources
git diff feat/stale-while-revalidate/invariant-safe..feat/stale-while-revalidate/final -- app config database tests resources docs
```
