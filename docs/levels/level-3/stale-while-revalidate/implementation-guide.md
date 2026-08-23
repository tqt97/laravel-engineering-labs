# Hướng dẫn triển khai — Stale-while-revalidate

## Structure

- `app/Labs/Level3/StaleWhileRevalidateLab.php`: executable domain scenario.
- `config/lab-stale-while-revalidate.php`: feature config.
- `tests/Feature/Levels/Level3/StaleWhileRevalidateLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/stale-while-revalidate.blade.php`, `resources/css/features/stale-while-revalidate.css`, `resources/js/features/stale-while-revalidate.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_STALE_WHILE_REVALIDATE_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=StaleWhileRevalidateLabTest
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
