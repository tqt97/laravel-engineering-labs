# Hướng dẫn triển khai — Secret/PII encryption

## Structure

- `app/Labs/Level2/SecretPiiEncryptionLab.php`: executable domain scenario.
- `config/lab-secret-pii-encryption.php`: feature config.
- `tests/Feature/Levels/Level2/SecretPiiEncryptionLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/secret-pii-encryption.blade.php`, `resources/css/features/secret-pii-encryption.css`, `resources/js/features/secret-pii-encryption.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_SECRET_PII_ENCRYPTION_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=SecretPiiEncryptionLabTest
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
