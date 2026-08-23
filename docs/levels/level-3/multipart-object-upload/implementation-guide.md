# Hướng dẫn triển khai — Multipart object upload

## Structure

- `app/Labs/Level3/MultipartObjectUploadLab.php`: executable domain scenario.
- `config/lab-multipart-object-upload.php`: feature config.
- `tests/Feature/Levels/Level3/MultipartObjectUploadLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/multipart-object-upload.blade.php`, `resources/css/features/multipart-object-upload.css`, `resources/js/features/multipart-object-upload.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_MULTIPART_OBJECT_UPLOAD_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=MultipartObjectUploadLabTest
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
