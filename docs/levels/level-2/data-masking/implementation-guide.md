# Hướng dẫn triển khai — Data masking

## Structure

- `app/Labs/Level2/DataMaskingLab.php`: executable domain scenario.
- `config/lab-data-masking.php`: feature config.
- `tests/Feature/Levels/Level2/DataMaskingLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/data-masking.blade.php`, `resources/css/features/data-masking.css`, `resources/js/features/data-masking.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_DATA_MASKING_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=DataMaskingLabTest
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
