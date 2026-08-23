# Draft/Publish bài viết — invariant-safe

> **Level 1** · branch `feat/draft-publish-bai-viet/invariant-safe`

## Bài toán

draft không public

## Trọng tâm

State, policy, scheduled publish

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/draft-publish-bai-viet/baseline`
- Next: `feat/draft-publish-bai-viet/final`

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

Mở `http://localhost:8000/labs/intermediate/draft-publish-bai-viet`.

## Tài liệu

- `docs/levels/level-1/draft-publish-bai-viet/README.md`
- `docs/levels/level-1/draft-publish-bai-viet/implementation-guide.md`
- `docs/levels/level-1/draft-publish-bai-viet/database.md`
- `docs/levels/level-1/draft-publish-bai-viet/deployment-guide.md`
- `docs/levels/level-1/draft-publish-bai-viet/review-checklist.md`

## Diff

```bash
git diff feat/draft-publish-bai-viet/baseline..feat/draft-publish-bai-viet/invariant-safe -- app config database tests resources
git diff feat/draft-publish-bai-viet/invariant-safe..feat/draft-publish-bai-viet/final -- app config database tests resources docs
```
