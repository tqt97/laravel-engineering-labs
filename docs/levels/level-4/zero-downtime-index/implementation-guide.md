# Hướng dẫn triển khai — Zero-downtime index

## Structure

- `app/Labs/Level4/ZeroDowntimeIndexLab.php`: executable domain scenario.
- `config/lab-zero-downtime-index.php`: feature config.
- `tests/Feature/Levels/Level4/ZeroDowntimeIndexLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/zero-downtime-index.blade.php`, `resources/css/features/zero-downtime-index.css`, `resources/js/features/zero-downtime-index.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_ZERO_DOWNTIME_INDEX_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=ZeroDowntimeIndexLabTest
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
