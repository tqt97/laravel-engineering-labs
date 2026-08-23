# Tenant sharding — final

> **Level 4** · branch `feat/tenant-sharding/final`

## Bài toán

scale tenant độc lập

## Trọng tâm

routing, migration, operational cost

## Phase hiện tại

`final` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/tenant-sharding/invariant-safe`
- Next: `main portal integration`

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

Mở `http://localhost:8000/labs/intermediate/tenant-sharding`.

## Tài liệu

- `docs/levels/level-4/tenant-sharding/README.md`
- `docs/levels/level-4/tenant-sharding/implementation-guide.md`
- `docs/levels/level-4/tenant-sharding/database.md`
- `docs/levels/level-4/tenant-sharding/deployment-guide.md`
- `docs/levels/level-4/tenant-sharding/review-checklist.md`

## Diff

```bash
git diff feat/tenant-sharding/baseline..feat/tenant-sharding/invariant-safe -- app config database tests resources
git diff feat/tenant-sharding/invariant-safe..feat/tenant-sharding/final -- app config database tests resources docs
```
