# Hồ sơ + avatar — invariant-safe

> **Level 1** · branch `feat/ho-so-plus-avatar/invariant-safe`

## Bài toán

cập nhật profile/file đồng bộ

## Trọng tâm

Form Request, storage, transaction boundary

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/ho-so-plus-avatar/baseline`
- Next: `feat/ho-so-plus-avatar/final`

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

Mở `http://localhost:8000/labs/intermediate/ho-so-plus-avatar`.

## Tài liệu

- `docs/levels/level-1/ho-so-plus-avatar/README.md`
- `docs/levels/level-1/ho-so-plus-avatar/implementation-guide.md`
- `docs/levels/level-1/ho-so-plus-avatar/database.md`
- `docs/levels/level-1/ho-so-plus-avatar/deployment-guide.md`
- `docs/levels/level-1/ho-so-plus-avatar/review-checklist.md`

## Diff

```bash
git diff feat/ho-so-plus-avatar/baseline..feat/ho-so-plus-avatar/invariant-safe -- app config database tests resources
git diff feat/ho-so-plus-avatar/invariant-safe..feat/ho-so-plus-avatar/final -- app config database tests resources docs
```
