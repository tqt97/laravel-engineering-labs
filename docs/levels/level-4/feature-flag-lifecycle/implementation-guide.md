# Hướng dẫn triển khai — Feature flag lifecycle

## Structure

- `app/Labs/Level4/FeatureFlagLifecycleLab.php`: executable domain scenario.
- `config/lab-feature-flag-lifecycle.php`: feature config.
- `tests/Feature/Levels/Level4/FeatureFlagLifecycleLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/feature-flag-lifecycle.blade.php`, `resources/css/features/feature-flag-lifecycle.css`, `resources/js/features/feature-flag-lifecycle.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_FEATURE_FLAG_LIFECYCLE_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=FeatureFlagLifecycleLabTest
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
