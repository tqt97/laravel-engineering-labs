# Hướng dẫn triển khai — Wishlist

## Structure

- `app/Labs/Level1/WishlistLab.php`: executable domain scenario.
- `config/lab-wishlist.php`: feature config.
- `tests/Feature/Levels/Level1/WishlistLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/wishlist.blade.php`, `resources/css/features/wishlist.css`, `resources/js/features/wishlist.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_WISHLIST_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=WishlistLabTest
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
