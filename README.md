# Secret/PII encryption — invariant-safe

> **Level 2** · branch `feat/secret-pii-encryption/invariant-safe`

## Bài toán

key rotation

## Trọng tâm

encryption boundary, versioned key

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/secret-pii-encryption/baseline`
- Next: `feat/secret-pii-encryption/final`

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

Mở `http://localhost:8000/labs/intermediate/secret-pii-encryption`.

## Tài liệu

- `docs/levels/level-2/secret-pii-encryption/README.md`
- `docs/levels/level-2/secret-pii-encryption/implementation-guide.md`
- `docs/levels/level-2/secret-pii-encryption/database.md`
- `docs/levels/level-2/secret-pii-encryption/deployment-guide.md`
- `docs/levels/level-2/secret-pii-encryption/review-checklist.md`

## Diff

```bash
git diff feat/secret-pii-encryption/baseline..feat/secret-pii-encryption/invariant-safe -- app config database tests resources
git diff feat/secret-pii-encryption/invariant-safe..feat/secret-pii-encryption/final -- app config database tests resources docs
```
