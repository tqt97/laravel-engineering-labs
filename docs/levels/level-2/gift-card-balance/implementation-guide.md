# Hướng dẫn triển khai — Gift card balance

## Structure

- `app/Labs/Level2/GiftCardBalanceLab.php`: executable domain scenario.
- `config/lab-gift-card-balance.php`: feature config.
- `tests/Feature/Levels/Level2/GiftCardBalanceLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/gift-card-balance.blade.php`, `resources/css/features/gift-card-balance.css`, `resources/js/features/gift-card-balance.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_GIFT_CARD_BALANCE_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=GiftCardBalanceLabTest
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
