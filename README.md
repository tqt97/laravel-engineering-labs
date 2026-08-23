# Event schema versioning — invariant-safe

> **Level 3** · branch `feat/event-schema-versioning/invariant-safe`

## Bài toán

consumer cũ nhận event mới

## Trọng tâm

envelope/version/upcaster

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/event-schema-versioning/baseline`
- Next: `feat/event-schema-versioning/final`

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

Mở `http://localhost:8000/labs/intermediate/event-schema-versioning`.

## Tài liệu

- `docs/levels/level-3/event-schema-versioning/README.md`
- `docs/levels/level-3/event-schema-versioning/implementation-guide.md`
- `docs/levels/level-3/event-schema-versioning/database.md`
- `docs/levels/level-3/event-schema-versioning/deployment-guide.md`
- `docs/levels/level-3/event-schema-versioning/review-checklist.md`

## Diff

```bash
git diff feat/event-schema-versioning/baseline..feat/event-schema-versioning/invariant-safe -- app config database tests resources
git diff feat/event-schema-versioning/invariant-safe..feat/event-schema-versioning/final -- app config database tests resources docs
```
