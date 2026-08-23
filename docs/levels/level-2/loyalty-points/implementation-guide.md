# Hướng dẫn triển khai — Loyalty points

## Structure

- `app/Labs/Level2/LoyaltyPointsLab.php`: executable domain scenario.
- `config/lab-loyalty-points.php`: feature config.
- `tests/Feature/Levels/Level2/LoyaltyPointsLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/loyalty-points.blade.php`, `resources/css/features/loyalty-points.css`, `resources/js/features/loyalty-points.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_LOYALTY_POINTS_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=LoyaltyPointsLabTest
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
