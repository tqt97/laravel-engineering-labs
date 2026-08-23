# Hướng dẫn triển khai — Virus scan quarantine

## Structure

- `app/Labs/Level2/VirusScanQuarantineLab.php`: executable domain scenario.
- `config/lab-virus-scan-quarantine.php`: feature config.
- `tests/Feature/Levels/Level2/VirusScanQuarantineLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/virus-scan-quarantine.blade.php`, `resources/css/features/virus-scan-quarantine.css`, `resources/js/features/virus-scan-quarantine.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_VIRUS_SCAN_QUARANTINE_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=VirusScanQuarantineLabTest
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
