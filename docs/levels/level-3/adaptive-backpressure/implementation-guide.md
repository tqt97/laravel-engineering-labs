# Hướng dẫn triển khai — Adaptive backpressure

## Structure

- `app/Labs/Level3/AdaptiveBackpressureLab.php`: executable domain scenario.
- `config/lab-adaptive-backpressure.php`: feature config.
- `tests/Feature/Levels/Level3/AdaptiveBackpressureLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/adaptive-backpressure.blade.php`, `resources/css/features/adaptive-backpressure.css`, `resources/js/features/adaptive-backpressure.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_ADAPTIVE_BACKPRESSURE_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=AdaptiveBackpressureLabTest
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
