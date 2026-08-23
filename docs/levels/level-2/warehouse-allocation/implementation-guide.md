# Hướng dẫn triển khai — Warehouse allocation

## Structure

- `app/Labs/Level2/WarehouseAllocationLab.php`: executable domain scenario.
- `config/lab-warehouse-allocation.php`: feature config.
- `tests/Feature/Levels/Level2/WarehouseAllocationLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/warehouse-allocation.blade.php`, `resources/css/features/warehouse-allocation.css`, `resources/js/features/warehouse-allocation.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_WAREHOUSE_ALLOCATION_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=WarehouseAllocationLabTest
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
