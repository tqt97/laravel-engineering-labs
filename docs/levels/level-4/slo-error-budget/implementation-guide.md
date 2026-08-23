# Hướng dẫn triển khai — SLO/Error budget

## Structure

- `app/Labs/Level4/SloErrorBudgetLab.php`: executable domain scenario.
- `config/lab-slo-error-budget.php`: feature config.
- `tests/Feature/Levels/Level4/SloErrorBudgetLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/slo-error-budget.blade.php`, `resources/css/features/slo-error-budget.css`, `resources/js/features/slo-error-budget.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_SLO_ERROR_BUDGET_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=SloErrorBudgetLabTest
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
