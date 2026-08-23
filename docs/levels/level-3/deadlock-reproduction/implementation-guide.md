# Hướng dẫn triển khai — Deadlock reproduction

## Structure

- `app/Labs/Level3/DeadlockReproductionLab.php`: executable domain scenario.
- `config/lab-deadlock-reproduction.php`: feature config.
- `tests/Feature/Levels/Level3/DeadlockReproductionLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/deadlock-reproduction.blade.php`, `resources/css/features/deadlock-reproduction.css`, `resources/js/features/deadlock-reproduction.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_DEADLOCK_REPRODUCTION_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=DeadlockReproductionLabTest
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
