# Hướng dẫn triển khai — Event schema versioning

## Structure

- `app/Labs/Level3/EventSchemaVersioningLab.php`: executable domain scenario.
- `config/lab-event-schema-versioning.php`: feature config.
- `tests/Feature/Levels/Level3/EventSchemaVersioningLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/event-schema-versioning.blade.php`, `resources/css/features/event-schema-versioning.css`, `resources/js/features/event-schema-versioning.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_EVENT_SCHEMA_VERSIONING_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=EventSchemaVersioningLabTest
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
