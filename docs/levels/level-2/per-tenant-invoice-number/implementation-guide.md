# Hướng dẫn triển khai — Per-tenant invoice number

## Structure

- `app/Labs/Level2/PerTenantInvoiceNumberLab.php`: executable domain scenario.
- `config/lab-per-tenant-invoice-number.php`: feature config.
- `tests/Feature/Levels/Level2/PerTenantInvoiceNumberLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/per-tenant-invoice-number.blade.php`, `resources/css/features/per-tenant-invoice-number.css`, `resources/js/features/per-tenant-invoice-number.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_PER_TENANT_INVOICE_NUMBER_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=PerTenantInvoiceNumberLabTest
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
