# Tamper-evident audit — baseline

> **Level 3** · branch `feat/tamper-evident-audit/baseline`

## Bài toán

audit record bị sửa

## Trọng tâm

hash chain, append-only policy

## Phase hiện tại

`baseline` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `main shared runtime`
- Next: `feat/tamper-evident-audit/invariant-safe`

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

Mở `http://localhost:8000/labs/intermediate/tamper-evident-audit`.

## Tài liệu

- `docs/levels/level-3/tamper-evident-audit/README.md`
- `docs/levels/level-3/tamper-evident-audit/implementation-guide.md`
- `docs/levels/level-3/tamper-evident-audit/database.md`
- `docs/levels/level-3/tamper-evident-audit/deployment-guide.md`
- `docs/levels/level-3/tamper-evident-audit/review-checklist.md`

## Diff

```bash
git diff feat/tamper-evident-audit/baseline..feat/tamper-evident-audit/invariant-safe -- app config database tests resources
git diff feat/tamper-evident-audit/invariant-safe..feat/tamper-evident-audit/final -- app config database tests resources docs
```
