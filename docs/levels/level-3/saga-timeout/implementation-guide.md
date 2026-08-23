# Hướng dẫn triển khai — Saga timeout

## Structure

- `app/Labs/Level3/SagaTimeoutLab.php`: executable domain scenario.
- `config/lab-saga-timeout.php`: feature config.
- `tests/Feature/Levels/Level3/SagaTimeoutLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/saga-timeout.blade.php`, `resources/css/features/saga-timeout.css`, `resources/js/features/saga-timeout.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_SAGA_TIMEOUT_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=SagaTimeoutLabTest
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
