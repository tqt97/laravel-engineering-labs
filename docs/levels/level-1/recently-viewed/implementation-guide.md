# Hướng dẫn triển khai — Recently viewed

## Structure

- `app/Labs/Level1/RecentlyViewedLab.php`: executable domain scenario.
- `config/lab-recently-viewed.php`: feature config.
- `tests/Feature/Levels/Level1/RecentlyViewedLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/recently-viewed.blade.php`, `resources/css/features/recently-viewed.css`, `resources/js/features/recently-viewed.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_RECENTLY_VIEWED_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=RecentlyViewedLabTest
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
