# Hướng dẫn triển khai — CDN signed URL rotation

## Structure

- `app/Labs/Level3/CdnSignedUrlRotationLab.php`: executable domain scenario.
- `config/lab-cdn-signed-url-rotation.php`: feature config.
- `tests/Feature/Levels/Level3/CdnSignedUrlRotationLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/cdn-signed-url-rotation.blade.php`, `resources/css/features/cdn-signed-url-rotation.css`, `resources/js/features/cdn-signed-url-rotation.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_CDN_SIGNED_URL_ROTATION_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=CdnSignedUrlRotationLabTest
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
