# Hướng dẫn triển khai — Order cancellation window

## Structure

- `app/Labs/Level2/OrderCancellationWindowLab.php`: executable domain scenario.
- `config/lab-order-cancellation-window.php`: feature config.
- `tests/Feature/Levels/Level2/OrderCancellationWindowLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/order-cancellation-window.blade.php`, `resources/css/features/order-cancellation-window.css`, `resources/js/features/order-cancellation-window.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_ORDER_CANCELLATION_WINDOW_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=OrderCancellationWindowLabTest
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
