# Hướng dẫn triển khai — Contact form anti-spam

## Structure

- `app/Labs/Level1/ContactFormAntiSpamLab.php`: executable domain scenario.
- `config/lab-contact-form-anti-spam.php`: feature config.
- `tests/Feature/Levels/Level1/ContactFormAntiSpamLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/contact-form-anti-spam.blade.php`, `resources/css/features/contact-form-anti-spam.css`, `resources/js/features/contact-form-anti-spam.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_CONTACT_FORM_ANTI_SPAM_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=ContactFormAntiSpamLabTest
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
