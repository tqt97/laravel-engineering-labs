# Hướng dẫn triển khai — UUIDv7/Snowflake IDs

## Structure

- `app/Labs/Level4/Uuidv7SnowflakeIdsLab.php`: executable domain scenario.
- `config/lab-uuidv7-snowflake-ids.php`: feature config.
- `tests/Feature/Levels/Level4/Uuidv7SnowflakeIdsLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/uuidv7-snowflake-ids.blade.php`, `resources/css/features/uuidv7-snowflake-ids.css`, `resources/js/features/uuidv7-snowflake-ids.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_UUIDV7_SNOWFLAKE_IDS_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=Uuidv7SnowflakeIdsLabTest
npm run dev
php artisan serve
```

## Review checklist

- [ ] Business invariant được viết rõ.
- [ ] Config/secret không leak ra browser.
- [ ] Database constraint/index khớp access pattern nếu có DB.
- [ ] Retry/queue có bounded attempts và idempotency khi cần.
- [ ] UI evidence phân biệt warning/failure/success.
- [ ] Test chứng minh safe path, không chỉ constructor/syntax.
