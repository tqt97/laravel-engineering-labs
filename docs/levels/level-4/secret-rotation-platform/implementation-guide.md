# Hướng dẫn triển khai — Secret rotation platform

## Structure

- `app/Labs/Level4/SecretRotationPlatformLab.php`: executable domain scenario.
- `config/lab-secret-rotation-platform.php`: feature config.
- `tests/Feature/Levels/Level4/SecretRotationPlatformLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/secret-rotation-platform.blade.php`, `resources/css/features/secret-rotation-platform.css`, `resources/js/features/secret-rotation-platform.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_SECRET_ROTATION_PLATFORM_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=SecretRotationPlatformLabTest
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
