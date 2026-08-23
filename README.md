# API token scopes — invariant-safe

> **Level 2** · branch `feat/api-token-scopes/invariant-safe`

## Bài toán

token chỉ được quyền cần thiết

## Trọng tâm

capability/policy, rotation

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/api-token-scopes/baseline`
- Next: `feat/api-token-scopes/final`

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

Mở `http://localhost:8000/labs/intermediate/api-token-scopes`.

## Tài liệu

- `docs/levels/level-2/api-token-scopes/README.md`
- `docs/levels/level-2/api-token-scopes/implementation-guide.md`
- `docs/levels/level-2/api-token-scopes/database.md`
- `docs/levels/level-2/api-token-scopes/deployment-guide.md`
- `docs/levels/level-2/api-token-scopes/review-checklist.md`

## Diff

```bash
git diff feat/api-token-scopes/baseline..feat/api-token-scopes/invariant-safe -- app config database tests resources
git diff feat/api-token-scopes/invariant-safe..feat/api-token-scopes/final -- app config database tests resources docs
```
