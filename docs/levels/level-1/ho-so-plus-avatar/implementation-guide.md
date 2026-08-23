# Hướng dẫn triển khai — Hồ sơ + avatar

## Structure

- `app/Labs/Level1/HoSoPlusAvatarLab.php`: executable domain scenario.
- `config/lab-ho-so-plus-avatar.php`: feature config.
- `tests/Feature/Levels/Level1/HoSoPlusAvatarLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/ho-so-plus-avatar.blade.php`, `resources/css/features/ho-so-plus-avatar.css`, `resources/js/features/ho-so-plus-avatar.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_HO_SO_PLUS_AVATAR_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=HoSoPlusAvatarLabTest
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
