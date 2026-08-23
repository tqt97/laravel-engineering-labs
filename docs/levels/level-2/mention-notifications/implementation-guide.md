# Hướng dẫn triển khai — Mention notifications

## Structure

- `app/Labs/Level2/MentionNotificationsLab.php`: executable domain scenario.
- `config/lab-mention-notifications.php`: feature config.
- `tests/Feature/Levels/Level2/MentionNotificationsLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/mention-notifications.blade.php`, `resources/css/features/mention-notifications.css`, `resources/js/features/mention-notifications.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_MENTION_NOTIFICATIONS_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=MentionNotificationsLabTest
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
