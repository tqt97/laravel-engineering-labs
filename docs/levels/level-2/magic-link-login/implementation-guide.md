# Hướng dẫn triển khai — Magic link login

## Structure

- `app/Labs/Level2/MagicLinkLoginLab.php`: executable domain scenario.
- `config/lab-magic-link-login.php`: feature config.
- `tests/Feature/Levels/Level2/MagicLinkLoginLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/magic-link-login.blade.php`, `resources/css/features/magic-link-login.css`, `resources/js/features/magic-link-login.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_MAGIC_LINK_LOGIN_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=MagicLinkLoginLabTest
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
