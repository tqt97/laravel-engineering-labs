# Magic link login — invariant-safe

> **Level 2** · branch `feat/magic-link-login/invariant-safe`

## Bài toán

passwordless link một lần

## Trọng tâm

token, expiry, replay prevention

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/magic-link-login/baseline`
- Next: `feat/magic-link-login/final`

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

Mở `http://localhost:8000/labs/intermediate/magic-link-login`.

## Tài liệu

- `docs/levels/level-2/magic-link-login/README.md`
- `docs/levels/level-2/magic-link-login/implementation-guide.md`
- `docs/levels/level-2/magic-link-login/database.md`
- `docs/levels/level-2/magic-link-login/deployment-guide.md`
- `docs/levels/level-2/magic-link-login/review-checklist.md`

## Diff

```bash
git diff feat/magic-link-login/baseline..feat/magic-link-login/invariant-safe -- app config database tests resources
git diff feat/magic-link-login/invariant-safe..feat/magic-link-login/final -- app config database tests resources docs
```
