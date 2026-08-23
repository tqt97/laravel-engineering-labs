# UUIDv7/Snowflake IDs — invariant-safe

> **Level 4** · branch `feat/uuidv7-snowflake-ids/invariant-safe`

## Bài toán

ID phân tán và locality

## Trọng tâm

ordering, uniqueness, DB index

## Phase hiện tại

`invariant-safe` — tài liệu và code trong branch phản ánh đúng mức tiến hóa này; không backport solution của phase sau.

- Previous: `feat/uuidv7-snowflake-ids/baseline`
- Next: `feat/uuidv7-snowflake-ids/final`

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

Mở `http://localhost:8000/labs/intermediate/uuidv7-snowflake-ids`.

## Tài liệu

- `docs/levels/level-4/uuidv7-snowflake-ids/README.md`
- `docs/levels/level-4/uuidv7-snowflake-ids/implementation-guide.md`
- `docs/levels/level-4/uuidv7-snowflake-ids/database.md`
- `docs/levels/level-4/uuidv7-snowflake-ids/deployment-guide.md`
- `docs/levels/level-4/uuidv7-snowflake-ids/review-checklist.md`

## Diff

```bash
git diff feat/uuidv7-snowflake-ids/baseline..feat/uuidv7-snowflake-ids/invariant-safe -- app config database tests resources
git diff feat/uuidv7-snowflake-ids/invariant-safe..feat/uuidv7-snowflake-ids/final -- app config database tests resources docs
```
