# Hướng dẫn triển khai — Cross-module transaction

## Structure

- `app/Labs/Level4/CrossModuleTransactionLab.php`: executable domain scenario.
- `config/lab-cross-module-transaction.php`: feature config.
- `tests/Feature/Levels/Level4/CrossModuleTransactionLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/cross-module-transaction.blade.php`, `resources/css/features/cross-module-transaction.css`, `resources/js/features/cross-module-transaction.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_CROSS_MODULE_TRANSACTION_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=CrossModuleTransactionLabTest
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
