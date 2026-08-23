# Export job + signed link — invariant-safe

> **Level 2** · branch `feat/export-job-plus-signed-link/invariant-safe`

## Bài toán

export lâu và download an toàn

## Trọng tâm

Queue, object storage, signed URL

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/export-job-plus-signed-link/baseline`
- Next: `feat/export-job-plus-signed-link/final`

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

Mở `http://localhost:8000/labs/intermediate/export-job-plus-signed-link`.

## Tài liệu

- `docs/levels/level-2/export-job-plus-signed-link/README.md`
- `docs/levels/level-2/export-job-plus-signed-link/implementation-guide.md`
- `docs/levels/level-2/export-job-plus-signed-link/database.md`
- `docs/levels/level-2/export-job-plus-signed-link/deployment-guide.md`
- `docs/levels/level-2/export-job-plus-signed-link/review-checklist.md`

## Diff

```bash
git diff feat/export-job-plus-signed-link/baseline..feat/export-job-plus-signed-link/invariant-safe -- app config database tests resources
git diff feat/export-job-plus-signed-link/invariant-safe..feat/export-job-plus-signed-link/final -- app config database tests resources docs
```
