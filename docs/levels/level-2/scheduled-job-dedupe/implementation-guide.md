# Hướng dẫn triển khai — Scheduled job dedupe

## Structure

- `app/Labs/Level2/ScheduledJobDedupeLab.php`: executable domain scenario.
- `config/lab-scheduled-job-dedupe.php`: feature config.
- `tests/Feature/Levels/Level2/ScheduledJobDedupeLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/scheduled-job-dedupe.blade.php`, `resources/css/features/scheduled-job-dedupe.css`, `resources/js/features/scheduled-job-dedupe.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_SCHEDULED_JOB_DEDUPE_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=ScheduledJobDedupeLabTest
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
