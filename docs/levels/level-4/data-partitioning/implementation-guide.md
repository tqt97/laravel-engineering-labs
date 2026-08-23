# Hướng dẫn triển khai — Data partitioning

## Structure

- `app/Labs/Level4/DataPartitioningLab.php`: executable domain scenario.
- `config/lab-data-partitioning.php`: feature config.
- `tests/Feature/Levels/Level4/DataPartitioningLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/data-partitioning.blade.php`, `resources/css/features/data-partitioning.css`, `resources/js/features/data-partitioning.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_DATA_PARTITIONING_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=DataPartitioningLabTest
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
