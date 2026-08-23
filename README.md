# Mention notifications — invariant-safe

> **Level 2** · branch `feat/mention-notifications/invariant-safe`

## Bài toán

`@user` không gửi trùng

## Trọng tâm

parsing, dedupe, events

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/mention-notifications/baseline`
- Next: `feat/mention-notifications/final`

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

Mở `http://localhost:8000/labs/intermediate/mention-notifications`.

## Tài liệu

- `docs/levels/level-2/mention-notifications/README.md`
- `docs/levels/level-2/mention-notifications/implementation-guide.md`
- `docs/levels/level-2/mention-notifications/database.md`
- `docs/levels/level-2/mention-notifications/deployment-guide.md`
- `docs/levels/level-2/mention-notifications/review-checklist.md`

## Diff

```bash
git diff feat/mention-notifications/baseline..feat/mention-notifications/invariant-safe -- app config database tests resources
git diff feat/mention-notifications/invariant-safe..feat/mention-notifications/final -- app config database tests resources docs
```
