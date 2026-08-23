# Hướng dẫn triển khai — Flash sale stock

## Structure

- `app/Labs/Level2/FlashSaleStockLab.php`: executable domain scenario.
- `config/lab-flash-sale-stock.php`: feature config.
- `tests/Feature/Levels/Level2/FlashSaleStockLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/flash-sale-stock.blade.php`, `resources/css/features/flash-sale-stock.css`, `resources/js/features/flash-sale-stock.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_FLASH_SALE_STOCK_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=FlashSaleStockLabTest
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
