# Virus scan quarantine — invariant-safe

> **Level 2** · branch `feat/virus-scan-quarantine/invariant-safe`

## Bài toán

file chưa an toàn không public

## Trọng tâm

State, Adapter, quarantine

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/virus-scan-quarantine/baseline`
- Next: `feat/virus-scan-quarantine/final`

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

Mở `http://localhost:8000/labs/intermediate/virus-scan-quarantine`.

## Tài liệu

- `docs/levels/level-2/virus-scan-quarantine/README.md`
- `docs/levels/level-2/virus-scan-quarantine/implementation-guide.md`
- `docs/levels/level-2/virus-scan-quarantine/database.md`
- `docs/levels/level-2/virus-scan-quarantine/deployment-guide.md`
- `docs/levels/level-2/virus-scan-quarantine/review-checklist.md`

## Diff

```bash
git diff feat/virus-scan-quarantine/baseline..feat/virus-scan-quarantine/invariant-safe -- app config database tests resources
git diff feat/virus-scan-quarantine/invariant-safe..feat/virus-scan-quarantine/final -- app config database tests resources docs
```
