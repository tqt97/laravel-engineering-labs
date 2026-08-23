# Credit note — baseline

> **Level 2** · branch `feat/credit-note/baseline`

## Bài toán

sửa invoice không mutate lịch sử

## Trọng tâm

immutable accounting document

## Phase hiện tại

`baseline` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `main shared runtime`
- Next: `feat/credit-note/invariant-safe`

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

Mở `http://localhost:8000/labs/intermediate/credit-note`.

## Tài liệu

- `docs/levels/level-2/credit-note/README.md`
- `docs/levels/level-2/credit-note/implementation-guide.md`
- `docs/levels/level-2/credit-note/database.md`
- `docs/levels/level-2/credit-note/deployment-guide.md`
- `docs/levels/level-2/credit-note/review-checklist.md`

## Diff

```bash
git diff feat/credit-note/baseline..feat/credit-note/invariant-safe -- app config database tests resources
git diff feat/credit-note/invariant-safe..feat/credit-note/final -- app config database tests resources docs
```
