# Hướng dẫn triển khai — Multi-tenant noisy neighbor

## Structure

- `app/Labs/Level3/MultiTenantNoisyNeighborLab.php`: executable domain scenario.
- `config/lab-multi-tenant-noisy-neighbor.php`: feature config.
- `tests/Feature/Levels/Level3/MultiTenantNoisyNeighborLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/multi-tenant-noisy-neighbor.blade.php`, `resources/css/features/multi-tenant-noisy-neighbor.css`, `resources/js/features/multi-tenant-noisy-neighbor.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_MULTI_TENANT_NOISY_NEIGHBOR_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=MultiTenantNoisyNeighborLabTest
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
