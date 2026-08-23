# Hướng dẫn triển khai — Search projection

## Structure

- `app/Labs/Level4/SearchProjectionLab.php`: executable domain scenario.
- `config/lab-search-projection.php`: feature config.
- `tests/Feature/Levels/Level4/SearchProjectionLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/search-projection.blade.php`, `resources/css/features/search-projection.css`, `resources/js/features/search-projection.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_SEARCH_PROJECTION_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=SearchProjectionLabTest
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
