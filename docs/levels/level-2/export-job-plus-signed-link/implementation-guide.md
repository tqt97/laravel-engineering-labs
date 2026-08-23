# Hướng dẫn triển khai — Export job + signed link

## Structure

- `app/Labs/Level2/ExportJobPlusSignedLinkLab.php`: executable domain scenario.
- `config/lab-export-job-plus-signed-link.php`: feature config.
- `tests/Feature/Levels/Level2/ExportJobPlusSignedLinkLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/export-job-plus-signed-link.blade.php`, `resources/css/features/export-job-plus-signed-link.css`, `resources/js/features/export-job-plus-signed-link.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_EXPORT_JOB_PLUS_SIGNED_LINK_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=ExportJobPlusSignedLinkLabTest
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
