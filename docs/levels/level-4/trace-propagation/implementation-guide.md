# Hướng dẫn triển khai — Trace propagation

## Structure

- `app/Labs/Level4/TracePropagationLab.php`: executable domain scenario.
- `config/lab-trace-propagation.php`: feature config.
- `tests/Feature/Levels/Level4/TracePropagationLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/trace-propagation.blade.php`, `resources/css/features/trace-propagation.css`, `resources/js/features/trace-propagation.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_TRACE_PROPAGATION_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=TracePropagationLabTest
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
