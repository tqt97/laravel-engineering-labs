# Compensation failure — invariant-safe

> **Level 3** · branch `feat/compensation-failure/invariant-safe`

## Bài toán

rollback business cũng fail

## Trọng tâm

retry/reconcile/manual intervention

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/compensation-failure/baseline`
- Next: `feat/compensation-failure/final`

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

Mở `http://localhost:8000/labs/intermediate/compensation-failure`.

## Tài liệu

- `docs/levels/level-3/compensation-failure/README.md`
- `docs/levels/level-3/compensation-failure/implementation-guide.md`
- `docs/levels/level-3/compensation-failure/database.md`
- `docs/levels/level-3/compensation-failure/deployment-guide.md`
- `docs/levels/level-3/compensation-failure/review-checklist.md`

## Diff

```bash
git diff feat/compensation-failure/baseline..feat/compensation-failure/invariant-safe -- app config database tests resources
git diff feat/compensation-failure/invariant-safe..feat/compensation-failure/final -- app config database tests resources docs
```
