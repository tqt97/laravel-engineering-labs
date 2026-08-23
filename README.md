# Data masking — invariant-safe

> **Level 2** · branch `feat/data-masking/invariant-safe`

## Bài toán

log/export không lộ PII

## Trọng tâm

Decorator, policy

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/data-masking/baseline`
- Next: `feat/data-masking/final`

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

Mở `http://localhost:8000/labs/intermediate/data-masking`.

## Tài liệu

- `docs/levels/level-2/data-masking/README.md`
- `docs/levels/level-2/data-masking/implementation-guide.md`
- `docs/levels/level-2/data-masking/database.md`
- `docs/levels/level-2/data-masking/deployment-guide.md`
- `docs/levels/level-2/data-masking/review-checklist.md`

## Diff

```bash
git diff feat/data-masking/baseline..feat/data-masking/invariant-safe -- app config database tests resources
git diff feat/data-masking/invariant-safe..feat/data-masking/final -- app config database tests resources docs
```
