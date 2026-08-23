# Hướng dẫn triển khai — Scheduled publish

## Structure

- `app/Labs/Level2/ScheduledPublishLab.php`: executable domain scenario.
- `config/lab-scheduled-publish.php`: feature config.
- `tests/Feature/Levels/Level2/ScheduledPublishLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/scheduled-publish.blade.php`, `resources/css/features/scheduled-publish.css`, `resources/js/features/scheduled-publish.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_SCHEDULED_PUBLISH_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=ScheduledPublishLabTest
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
