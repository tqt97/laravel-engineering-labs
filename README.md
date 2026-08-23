# GDPR erase vs legal hold — baseline

> **Level 3** · branch `feat/gdpr-erase-vs-legal-hold/baseline`

## Bài toán

delete nhưng phải giữ chứng từ

## Trọng tâm

retention policy, anonymization

## Phase hiện tại

`baseline` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `main shared runtime`
- Next: `feat/gdpr-erase-vs-legal-hold/invariant-safe`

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

Mở `http://localhost:8000/labs/intermediate/gdpr-erase-vs-legal-hold`.

## Tài liệu

- `docs/levels/level-3/gdpr-erase-vs-legal-hold/README.md`
- `docs/levels/level-3/gdpr-erase-vs-legal-hold/implementation-guide.md`
- `docs/levels/level-3/gdpr-erase-vs-legal-hold/database.md`
- `docs/levels/level-3/gdpr-erase-vs-legal-hold/deployment-guide.md`
- `docs/levels/level-3/gdpr-erase-vs-legal-hold/review-checklist.md`

## Diff

```bash
git diff feat/gdpr-erase-vs-legal-hold/baseline..feat/gdpr-erase-vs-legal-hold/invariant-safe -- app config database tests resources
git diff feat/gdpr-erase-vs-legal-hold/invariant-safe..feat/gdpr-erase-vs-legal-hold/final -- app config database tests resources docs
```
