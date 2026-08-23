# Recovery codes — baseline

> **Level 2** · branch `feat/recovery-codes/baseline`

## Bài toán

code dùng một lần

## Trọng tâm

hashing, atomic consume

## Phase hiện tại

`baseline` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `main shared runtime`
- Next: `feat/recovery-codes/invariant-safe`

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

Mở `http://localhost:8000/labs/intermediate/recovery-codes`.

## Tài liệu

- `docs/levels/level-2/recovery-codes/README.md`
- `docs/levels/level-2/recovery-codes/implementation-guide.md`
- `docs/levels/level-2/recovery-codes/database.md`
- `docs/levels/level-2/recovery-codes/deployment-guide.md`
- `docs/levels/level-2/recovery-codes/review-checklist.md`

## Diff

```bash
git diff feat/recovery-codes/baseline..feat/recovery-codes/invariant-safe -- app config database tests resources
git diff feat/recovery-codes/invariant-safe..feat/recovery-codes/final -- app config database tests resources docs
```
