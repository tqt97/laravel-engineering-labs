# Zero-downtime index — invariant-safe

> **Level 4** · branch `feat/zero-downtime-index/invariant-safe`

## Bài toán

index lớn production

## Trọng tâm

concurrent index/build strategy

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/zero-downtime-index/baseline`
- Next: `feat/zero-downtime-index/final`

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

Mở `http://localhost:8000/labs/intermediate/zero-downtime-index`.

## Tài liệu

- `docs/levels/level-4/zero-downtime-index/README.md`
- `docs/levels/level-4/zero-downtime-index/implementation-guide.md`
- `docs/levels/level-4/zero-downtime-index/database.md`
- `docs/levels/level-4/zero-downtime-index/deployment-guide.md`
- `docs/levels/level-4/zero-downtime-index/review-checklist.md`

## Diff

```bash
git diff feat/zero-downtime-index/baseline..feat/zero-downtime-index/invariant-safe -- app config database tests resources
git diff feat/zero-downtime-index/invariant-safe..feat/zero-downtime-index/final -- app config database tests resources docs
```
