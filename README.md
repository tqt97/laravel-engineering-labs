# Contact form anti-spam — invariant-safe

> **Level 1** · branch `feat/contact-form-anti-spam/invariant-safe`

## Bài toán

double-submit/bot

## Trọng tâm

throttle, honeypot, idempotency

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/contact-form-anti-spam/baseline`
- Next: `feat/contact-form-anti-spam/final`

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

Mở `http://localhost:8000/labs/intermediate/contact-form-anti-spam`.

## Tài liệu

- `docs/levels/level-1/contact-form-anti-spam/README.md`
- `docs/levels/level-1/contact-form-anti-spam/implementation-guide.md`
- `docs/levels/level-1/contact-form-anti-spam/database.md`
- `docs/levels/level-1/contact-form-anti-spam/deployment-guide.md`
- `docs/levels/level-1/contact-form-anti-spam/review-checklist.md`

## Diff

```bash
git diff feat/contact-form-anti-spam/baseline..feat/contact-form-anti-spam/invariant-safe -- app config database tests resources
git diff feat/contact-form-anti-spam/invariant-safe..feat/contact-form-anti-spam/final -- app config database tests resources docs
```
