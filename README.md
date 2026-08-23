# Referral code — invariant-safe

> **Level 1** · branch `feat/referral-code/invariant-safe`

## Bài toán

unique code + attribution

## Trọng tâm

unique identity, immutable attribution

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/referral-code/baseline`
- Next: `feat/referral-code/final`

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

Mở `http://localhost:8000/labs/intermediate/referral-code`.

## Tài liệu

- `docs/levels/level-1/referral-code/README.md`
- `docs/levels/level-1/referral-code/implementation-guide.md`
- `docs/levels/level-1/referral-code/database.md`
- `docs/levels/level-1/referral-code/deployment-guide.md`
- `docs/levels/level-1/referral-code/review-checklist.md`

## Diff

```bash
git diff feat/referral-code/baseline..feat/referral-code/invariant-safe -- app config database tests resources
git diff feat/referral-code/invariant-safe..feat/referral-code/final -- app config database tests resources docs
```
