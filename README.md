# Sổ địa chỉ — invariant-safe

> **Level 1** · branch `feat/so-ia-chi/invariant-safe`

## Bài toán

default address chỉ có một

## Trọng tâm

aggregate rule, unique/default invariant

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/so-ia-chi/baseline`
- Next: `feat/so-ia-chi/final`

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

Mở `http://localhost:8000/labs/intermediate/so-ia-chi`.

## Tài liệu

- `docs/levels/level-1/so-ia-chi/README.md`
- `docs/levels/level-1/so-ia-chi/implementation-guide.md`
- `docs/levels/level-1/so-ia-chi/database.md`
- `docs/levels/level-1/so-ia-chi/deployment-guide.md`
- `docs/levels/level-1/so-ia-chi/review-checklist.md`

## Diff

```bash
git diff feat/so-ia-chi/baseline..feat/so-ia-chi/invariant-safe -- app config database tests resources
git diff feat/so-ia-chi/invariant-safe..feat/so-ia-chi/final -- app config database tests resources docs
```
