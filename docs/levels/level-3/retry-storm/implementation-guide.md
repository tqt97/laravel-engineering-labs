# Hướng dẫn triển khai — Retry storm

## Structure

- `app/Labs/Level3/RetryStormLab.php`: executable domain scenario.
- `config/lab-retry-storm.php`: feature config.
- `tests/Feature/Levels/Level3/RetryStormLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/retry-storm.blade.php`, `resources/css/features/retry-storm.css`, `resources/js/features/retry-storm.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_RETRY_STORM_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=RetryStormLabTest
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
