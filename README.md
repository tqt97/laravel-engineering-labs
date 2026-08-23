# Read-your-writes — invariant-safe

> **Level 3** · branch `feat/read-your-writes/invariant-safe`

## Bài toán

replica lag sau update

## Trọng tâm

primary stickiness, consistency policy

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/read-your-writes/baseline`
- Next: `feat/read-your-writes/final`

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

Mở `http://localhost:8000/labs/intermediate/read-your-writes`.

## Tài liệu

- `docs/levels/level-3/read-your-writes/README.md`
- `docs/levels/level-3/read-your-writes/implementation-guide.md`
- `docs/levels/level-3/read-your-writes/database.md`
- `docs/levels/level-3/read-your-writes/deployment-guide.md`
- `docs/levels/level-3/read-your-writes/review-checklist.md`

## Diff

```bash
git diff feat/read-your-writes/baseline..feat/read-your-writes/invariant-safe -- app config database tests resources
git diff feat/read-your-writes/invariant-safe..feat/read-your-writes/final -- app config database tests resources docs
```
