# SLO/Error budget — invariant-safe

> **Level 4** · branch `feat/slo-error-budget/invariant-safe`

## Bài toán

quyết định reliability bằng evidence

## Trọng tâm

SLI, SLO, shedding

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/slo-error-budget/baseline`
- Next: `feat/slo-error-budget/final`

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

Mở `http://localhost:8000/labs/intermediate/slo-error-budget`.

## Tài liệu

- `docs/levels/level-4/slo-error-budget/README.md`
- `docs/levels/level-4/slo-error-budget/implementation-guide.md`
- `docs/levels/level-4/slo-error-budget/database.md`
- `docs/levels/level-4/slo-error-budget/deployment-guide.md`
- `docs/levels/level-4/slo-error-budget/review-checklist.md`

## Diff

```bash
git diff feat/slo-error-budget/baseline..feat/slo-error-budget/invariant-safe -- app config database tests resources
git diff feat/slo-error-budget/invariant-safe..feat/slo-error-budget/final -- app config database tests resources docs
```
