# Hướng dẫn triển khai — Queue priority

## Structure

- `app/Labs/Level2/QueuePriorityLab.php`: executable domain scenario.
- `config/lab-queue-priority.php`: feature config.
- `tests/Feature/Levels/Level2/QueuePriorityLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/queue-priority.blade.php`, `resources/css/features/queue-priority.css`, `resources/js/features/queue-priority.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_QUEUE_PRIORITY_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=QueuePriorityLabTest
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
