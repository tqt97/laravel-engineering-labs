# Hướng dẫn triển khai — Guest cart → user cart

## Structure

- `app/Labs/Level2/GuestCartUserCartLab.php`: executable domain scenario.
- `config/lab-guest-cart-user-cart.php`: feature config.
- `tests/Feature/Levels/Level2/GuestCartUserCartLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/guest-cart-user-cart.blade.php`, `resources/css/features/guest-cart-user-cart.css`, `resources/js/features/guest-cart-user-cart.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_GUEST_CART_USER_CART_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=GuestCartUserCartLabTest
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
