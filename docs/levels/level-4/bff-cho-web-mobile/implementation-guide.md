# Hướng dẫn triển khai — BFF cho web/mobile

## Structure

- `app/Labs/Level4/BffChoWebMobileLab.php`: executable domain scenario.
- `config/lab-bff-cho-web-mobile.php`: feature config.
- `tests/Feature/Levels/Level4/BffChoWebMobileLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/bff-cho-web-mobile.blade.php`, `resources/css/features/bff-cho-web-mobile.css`, `resources/js/features/bff-cho-web-mobile.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_BFF_CHO_WEB_MOBILE_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=BffChoWebMobileLabTest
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
