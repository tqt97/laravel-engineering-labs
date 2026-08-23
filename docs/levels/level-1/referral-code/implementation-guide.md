# Hướng dẫn triển khai — Referral code

## Structure

- `app/Labs/Level1/ReferralCodeLab.php`: executable domain scenario.
- `config/lab-referral-code.php`: feature config.
- `tests/Feature/Levels/Level1/ReferralCodeLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/referral-code.blade.php`, `resources/css/features/referral-code.css`, `resources/js/features/referral-code.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_REFERRAL_CODE_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=ReferralCodeLabTest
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
