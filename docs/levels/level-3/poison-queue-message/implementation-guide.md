# Hướng dẫn triển khai — Poison queue message

## Structure

- `app/Labs/Level3/PoisonQueueMessageLab.php`: executable domain scenario.
- `config/lab-poison-queue-message.php`: feature config.
- `tests/Feature/Levels/Level3/PoisonQueueMessageLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/poison-queue-message.blade.php`, `resources/css/features/poison-queue-message.css`, `resources/js/features/poison-queue-message.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_POISON_QUEUE_MESSAGE_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=PoisonQueueMessageLabTest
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
