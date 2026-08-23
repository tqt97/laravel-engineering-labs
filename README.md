# Comment moderation — baseline

> **Level 2** · branch `feat/comment-moderation/baseline`

## Bài toán

pending/approved/rejected

## Trọng tâm

State, Policy, audit

## Phase hiện tại

`baseline` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `main shared runtime`
- Next: `feat/comment-moderation/invariant-safe`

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

Mở `http://localhost:8000/labs/intermediate/comment-moderation`.

## Tài liệu

- `docs/levels/level-2/comment-moderation/README.md`
- `docs/levels/level-2/comment-moderation/implementation-guide.md`
- `docs/levels/level-2/comment-moderation/database.md`
- `docs/levels/level-2/comment-moderation/deployment-guide.md`
- `docs/levels/level-2/comment-moderation/review-checklist.md`

## Diff

```bash
git diff feat/comment-moderation/baseline..feat/comment-moderation/invariant-safe -- app config database tests resources
git diff feat/comment-moderation/invariant-safe..feat/comment-moderation/final -- app config database tests resources docs
```
