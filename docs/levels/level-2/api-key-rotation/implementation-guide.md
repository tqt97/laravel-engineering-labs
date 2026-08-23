# Hướng dẫn triển khai — API key rotation

## Structure

- `app/Labs/Level2/ApiKeyRotationLab.php`: executable domain scenario.
- `config/lab-api-key-rotation.php`: feature config.
- `tests/Feature/Levels/Level2/ApiKeyRotationLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/api-key-rotation.blade.php`, `resources/css/features/api-key-rotation.css`, `resources/js/features/api-key-rotation.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_API_KEY_ROTATION_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=ApiKeyRotationLabTest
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
