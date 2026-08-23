# Hướng dẫn triển khai — Download one-time token

## Structure

- `app/Labs/Level1/DownloadOneTimeTokenLab.php`: executable domain scenario.
- `config/lab-download-one-time-token.php`: feature config.
- `tests/Feature/Levels/Level1/DownloadOneTimeTokenLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/download-one-time-token.blade.php`, `resources/css/features/download-one-time-token.css`, `resources/js/features/download-one-time-token.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_DOWNLOAD_ONE_TIME_TOKEN_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=DownloadOneTimeTokenLabTest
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
