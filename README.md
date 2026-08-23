# Search projection — invariant-safe

> **Level 4** · branch `feat/search-projection/invariant-safe`

## Bài toán

DB commit nhưng index async

## Trọng tâm

Outbox, projection/rebuild

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/search-projection/baseline`
- Next: `feat/search-projection/final`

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

Mở `http://localhost:8000/labs/intermediate/search-projection`.

## Tài liệu

- `docs/levels/level-4/search-projection/README.md`
- `docs/levels/level-4/search-projection/implementation-guide.md`
- `docs/levels/level-4/search-projection/database.md`
- `docs/levels/level-4/search-projection/deployment-guide.md`
- `docs/levels/level-4/search-projection/review-checklist.md`

## Diff

```bash
git diff feat/search-projection/baseline..feat/search-projection/invariant-safe -- app config database tests resources
git diff feat/search-projection/invariant-safe..feat/search-projection/final -- app config database tests resources docs
```
