# Hướng dẫn triển khai — Store credit

## Structure

- `app/Labs/Level2/StoreCreditLab.php`: executable domain scenario.
- `config/lab-store-credit.php`: feature config.
- `tests/Feature/Levels/Level2/StoreCreditLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/store-credit.blade.php`, `resources/css/features/store-credit.css`, `resources/js/features/store-credit.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_STORE_CREDIT_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=StoreCreditLabTest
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
