# Hướng dẫn triển khai — Refund idempotency

## Structure

- `app/Labs/Level2/RefundIdempotencyLab.php`: executable domain scenario.
- `config/lab-refund-idempotency.php`: feature config.
- `tests/Feature/Levels/Level2/RefundIdempotencyLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/refund-idempotency.blade.php`, `resources/css/features/refund-idempotency.css`, `resources/js/features/refund-idempotency.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_REFUND_IDEMPOTENCY_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=RefundIdempotencyLabTest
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
