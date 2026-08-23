# Hướng dẫn triển khai — Read-your-writes

## Structure

- `app/Labs/Level3/ReadYourWritesLab.php`: executable domain scenario.
- `config/lab-read-your-writes.php`: feature config.
- `tests/Feature/Levels/Level3/ReadYourWritesLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/read-your-writes.blade.php`, `resources/css/features/read-your-writes.css`, `resources/js/features/read-your-writes.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_READ_YOUR_WRITES_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=ReadYourWritesLabTest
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
