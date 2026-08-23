# CQRS read model — baseline

> **Level 4** · branch `feat/cqrs-read-model/baseline`

## Bài toán

read shape khác write model đáng kể

## Trọng tâm

projection, eventual consistency

## Phase hiện tại

`baseline` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `main shared runtime`
- Next: `feat/cqrs-read-model/invariant-safe`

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

Mở `http://localhost:8000/labs/intermediate/cqrs-read-model`.

## Tài liệu

- `docs/levels/level-4/cqrs-read-model/README.md`
- `docs/levels/level-4/cqrs-read-model/implementation-guide.md`
- `docs/levels/level-4/cqrs-read-model/database.md`
- `docs/levels/level-4/cqrs-read-model/deployment-guide.md`
- `docs/levels/level-4/cqrs-read-model/review-checklist.md`

## Diff

```bash
git diff feat/cqrs-read-model/baseline..feat/cqrs-read-model/invariant-safe -- app config database tests resources
git diff feat/cqrs-read-model/invariant-safe..feat/cqrs-read-model/final -- app config database tests resources docs
```
