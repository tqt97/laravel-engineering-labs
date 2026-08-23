# Hướng dẫn triển khai — Abandoned cart reminder

## Structure

- `app/Labs/Level2/AbandonedCartReminderLab.php`: executable domain scenario.
- `config/lab-abandoned-cart-reminder.php`: feature config.
- `tests/Feature/Levels/Level2/AbandonedCartReminderLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/abandoned-cart-reminder.blade.php`, `resources/css/features/abandoned-cart-reminder.css`, `resources/js/features/abandoned-cart-reminder.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_ABANDONED_CART_REMINDER_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=AbandonedCartReminderLabTest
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
