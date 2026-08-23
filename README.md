# Cache versioning — invariant-safe

> **Level 3** · branch `feat/cache-versioning/invariant-safe`

## Bài toán

deploy/schema đổi làm cache cũ lỗi

## Trọng tâm

namespace/version key

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/cache-versioning/baseline`
- Next: `feat/cache-versioning/final`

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

Mở `http://localhost:8000/labs/intermediate/cache-versioning`.

## Tài liệu

- `docs/levels/level-3/cache-versioning/README.md`
- `docs/levels/level-3/cache-versioning/implementation-guide.md`
- `docs/levels/level-3/cache-versioning/database.md`
- `docs/levels/level-3/cache-versioning/deployment-guide.md`
- `docs/levels/level-3/cache-versioning/review-checklist.md`

## Diff

```bash
git diff feat/cache-versioning/baseline..feat/cache-versioning/invariant-safe -- app config database tests resources
git diff feat/cache-versioning/invariant-safe..feat/cache-versioning/final -- app config database tests resources docs
```
