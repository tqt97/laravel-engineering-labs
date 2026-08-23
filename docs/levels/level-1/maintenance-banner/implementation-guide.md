# Hướng dẫn triển khai — Maintenance banner

## Structure

- `app/Labs/Level1/MaintenanceBannerLab.php`: executable domain scenario.
- `config/lab-maintenance-banner.php`: feature config.
- `tests/Feature/Levels/Level1/MaintenanceBannerLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/maintenance-banner.blade.php`, `resources/css/features/maintenance-banner.css`, `resources/js/features/maintenance-banner.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_MAINTENANCE_BANNER_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=MaintenanceBannerLabTest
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
