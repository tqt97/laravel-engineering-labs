# Hướng dẫn triển khai — Lease + fencing token

## Structure

- `app/Labs/Level3/LeasePlusFencingTokenLab.php`: executable domain scenario.
- `config/lab-lease-plus-fencing-token.php`: feature config.
- `tests/Feature/Levels/Level3/LeasePlusFencingTokenLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/lease-plus-fencing-token.blade.php`, `resources/css/features/lease-plus-fencing-token.css`, `resources/js/features/lease-plus-fencing-token.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_LEASE_PLUS_FENCING_TOKEN_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=LeasePlusFencingTokenLabTest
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
