# Hướng dẫn triển khai — Return/refund workflow

## Structure

- `app/Labs/Level2/ReturnRefundWorkflowLab.php`: executable domain scenario.
- `config/lab-return-refund-workflow.php`: feature config.
- `tests/Feature/Levels/Level2/ReturnRefundWorkflowLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/return-refund-workflow.blade.php`, `resources/css/features/return-refund-workflow.css`, `resources/js/features/return-refund-workflow.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_RETURN_REFUND_WORKFLOW_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=ReturnRefundWorkflowLabTest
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
