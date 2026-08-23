# Hướng dẫn triển khai — GDPR erase vs legal hold

## Structure

- `app/Labs/Level3/GdprEraseVsLegalHoldLab.php`: executable domain scenario.
- `config/lab-gdpr-erase-vs-legal-hold.php`: feature config.
- `tests/Feature/Levels/Level3/GdprEraseVsLegalHoldLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/gdpr-erase-vs-legal-hold.blade.php`, `resources/css/features/gdpr-erase-vs-legal-hold.css`, `resources/js/features/gdpr-erase-vs-legal-hold.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_GDPR_ERASE_VS_LEGAL_HOLD_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=GdprEraseVsLegalHoldLabTest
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
