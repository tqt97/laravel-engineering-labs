# Hướng dẫn triển khai — Canary config rollout

## Structure

- `app/Labs/Level4/CanaryConfigRolloutLab.php`: executable domain scenario.
- `config/lab-canary-config-rollout.php`: feature config.
- `tests/Feature/Levels/Level4/CanaryConfigRolloutLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/canary-config-rollout.blade.php`, `resources/css/features/canary-config-rollout.css`, `resources/js/features/canary-config-rollout.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_CANARY_CONFIG_ROLLOUT_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=CanaryConfigRolloutLabTest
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
