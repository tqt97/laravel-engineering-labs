# Hướng dẫn triển khai — Bulkhead isolation

## Structure

- `app/Labs/Level3/BulkheadIsolationLab.php`: executable domain scenario.
- `config/lab-bulkhead-isolation.php`: feature config.
- `tests/Feature/Levels/Level3/BulkheadIsolationLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/bulkhead-isolation.blade.php`, `resources/css/features/bulkhead-isolation.css`, `resources/js/features/bulkhead-isolation.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_BULKHEAD_ISOLATION_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=BulkheadIsolationLabTest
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
