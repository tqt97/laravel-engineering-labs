# TOTP MFA — invariant-safe

> **Level 2** · branch `feat/totp-mfa/invariant-safe`

## Bài toán

verify window/recovery

## Trọng tâm

Strategy, secret protection

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/totp-mfa/baseline`
- Next: `feat/totp-mfa/final`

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

Mở `http://localhost:8000/labs/intermediate/totp-mfa`.

## Tài liệu

- `docs/levels/level-2/totp-mfa/README.md`
- `docs/levels/level-2/totp-mfa/implementation-guide.md`
- `docs/levels/level-2/totp-mfa/database.md`
- `docs/levels/level-2/totp-mfa/deployment-guide.md`
- `docs/levels/level-2/totp-mfa/review-checklist.md`

## Diff

```bash
git diff feat/totp-mfa/baseline..feat/totp-mfa/invariant-safe -- app config database tests resources
git diff feat/totp-mfa/invariant-safe..feat/totp-mfa/final -- app config database tests resources docs
```
