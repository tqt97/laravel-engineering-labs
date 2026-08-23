# Multipart object upload — invariant-safe

> **Level 3** · branch `feat/multipart-object-upload/invariant-safe`

## Bài toán

upload GB, retry từng part

## Trọng tâm

object storage multipart

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/multipart-object-upload/baseline`
- Next: `feat/multipart-object-upload/final`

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

Mở `http://localhost:8000/labs/intermediate/multipart-object-upload`.

## Tài liệu

- `docs/levels/level-3/multipart-object-upload/README.md`
- `docs/levels/level-3/multipart-object-upload/implementation-guide.md`
- `docs/levels/level-3/multipart-object-upload/database.md`
- `docs/levels/level-3/multipart-object-upload/deployment-guide.md`
- `docs/levels/level-3/multipart-object-upload/review-checklist.md`

## Diff

```bash
git diff feat/multipart-object-upload/baseline..feat/multipart-object-upload/invariant-safe -- app config database tests resources
git diff feat/multipart-object-upload/invariant-safe..feat/multipart-object-upload/final -- app config database tests resources docs
```
