# Secret rotation platform — invariant-safe

> **Level 4** · branch `feat/secret-rotation-platform/invariant-safe`

## Bài toán

nhiều service cần đổi secret

## Trọng tâm

versioning, distribution

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/secret-rotation-platform/baseline`
- Next: `feat/secret-rotation-platform/final`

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

Mở `http://localhost:8000/labs/intermediate/secret-rotation-platform`.

## Tài liệu

- `docs/levels/level-4/secret-rotation-platform/README.md`
- `docs/levels/level-4/secret-rotation-platform/implementation-guide.md`
- `docs/levels/level-4/secret-rotation-platform/database.md`
- `docs/levels/level-4/secret-rotation-platform/deployment-guide.md`
- `docs/levels/level-4/secret-rotation-platform/review-checklist.md`

## Diff

```bash
git diff feat/secret-rotation-platform/baseline..feat/secret-rotation-platform/invariant-safe -- app config database tests resources
git diff feat/secret-rotation-platform/invariant-safe..feat/secret-rotation-platform/final -- app config database tests resources docs
```
