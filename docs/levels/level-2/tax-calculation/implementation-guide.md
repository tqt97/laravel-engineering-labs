# Hướng dẫn triển khai — Tax calculation

## Structure

- `app/Labs/Level2/TaxCalculationLab.php`: executable domain scenario.
- `config/lab-tax-calculation.php`: feature config.
- `tests/Feature/Levels/Level2/TaxCalculationLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/tax-calculation.blade.php`, `resources/css/features/tax-calculation.css`, `resources/js/features/tax-calculation.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_TAX_CALCULATION_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=TaxCalculationLabTest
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
