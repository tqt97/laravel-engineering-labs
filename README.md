# Image processing jobs — invariant-safe

> **Level 2** · branch `feat/image-processing-jobs/invariant-safe`

## Bài toán

thumbnail nhiều size

## Trọng tâm

Pipeline, job chain, failure isolation

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/image-processing-jobs/baseline`
- Next: `feat/image-processing-jobs/final`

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

Mở `http://localhost:8000/labs/intermediate/image-processing-jobs`.

## Tài liệu

- `docs/levels/level-2/image-processing-jobs/README.md`
- `docs/levels/level-2/image-processing-jobs/implementation-guide.md`
- `docs/levels/level-2/image-processing-jobs/database.md`
- `docs/levels/level-2/image-processing-jobs/deployment-guide.md`
- `docs/levels/level-2/image-processing-jobs/review-checklist.md`

## Diff

```bash
git diff feat/image-processing-jobs/baseline..feat/image-processing-jobs/invariant-safe -- app config database tests resources
git diff feat/image-processing-jobs/invariant-safe..feat/image-processing-jobs/final -- app config database tests resources docs
```
