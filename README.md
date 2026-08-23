# Workflow process manager — final

> **Level 4** · branch `feat/workflow-process-manager/final`

## Bài toán

nhiều step lâu dài

## Trọng tâm

durable state machine

## Phase hiện tại

`final` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/workflow-process-manager/invariant-safe`
- Next: `main portal integration`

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

Mở `http://localhost:8000/labs/intermediate/workflow-process-manager`.

## Tài liệu

- `docs/levels/level-4/workflow-process-manager/README.md`
- `docs/levels/level-4/workflow-process-manager/implementation-guide.md`
- `docs/levels/level-4/workflow-process-manager/database.md`
- `docs/levels/level-4/workflow-process-manager/deployment-guide.md`
- `docs/levels/level-4/workflow-process-manager/review-checklist.md`

## Diff

```bash
git diff feat/workflow-process-manager/baseline..feat/workflow-process-manager/invariant-safe -- app config database tests resources
git diff feat/workflow-process-manager/invariant-safe..feat/workflow-process-manager/final -- app config database tests resources docs
```
