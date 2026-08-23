# Hướng dẫn triển khai — Image processing jobs

## Structure

- `app/Labs/Level2/ImageProcessingJobsLab.php`: executable domain scenario.
- `config/lab-image-processing-jobs.php`: feature config.
- `tests/Feature/Levels/Level2/ImageProcessingJobsLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/image-processing-jobs.blade.php`, `resources/css/features/image-processing-jobs.css`, `resources/js/features/image-processing-jobs.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_IMAGE_PROCESSING_JOBS_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=ImageProcessingJobsLabTest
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
