# Hướng dẫn triển khai — Optimistic vs pessimistic

## Structure

- `app/Labs/Level3/OptimisticVsPessimisticLab.php`: executable domain scenario.
- `config/lab-optimistic-vs-pessimistic.php`: feature config.
- `tests/Feature/Levels/Level3/OptimisticVsPessimisticLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/optimistic-vs-pessimistic.blade.php`, `resources/css/features/optimistic-vs-pessimistic.css`, `resources/js/features/optimistic-vs-pessimistic.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_OPTIMISTIC_VS_PESSIMISTIC_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=OptimisticVsPessimisticLabTest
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
