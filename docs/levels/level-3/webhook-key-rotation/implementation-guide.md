# Hướng dẫn triển khai — Webhook key rotation

## Structure

- `app/Labs/Level3/WebhookKeyRotationLab.php`: executable domain scenario.
- `config/lab-webhook-key-rotation.php`: feature config.
- `tests/Feature/Levels/Level3/WebhookKeyRotationLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/webhook-key-rotation.blade.php`, `resources/css/features/webhook-key-rotation.css`, `resources/js/features/webhook-key-rotation.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_WEBHOOK_KEY_ROTATION_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=WebhookKeyRotationLabTest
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
