# Hướng dẫn triển khai — Tenant sharding

## Structure

- `app/Labs/Level4/TenantShardingLab.php`: executable domain scenario.
- `config/lab-tenant-sharding.php`: feature config.
- `tests/Feature/Levels/Level4/TenantShardingLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/tenant-sharding.blade.php`, `resources/css/features/tenant-sharding.css`, `resources/js/features/tenant-sharding.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_TENANT_SHARDING_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=TenantShardingLabTest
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
