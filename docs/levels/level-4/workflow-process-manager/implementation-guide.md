# Hướng dẫn triển khai — Workflow process manager

## Structure

- `app/Labs/Level4/WorkflowProcessManagerLab.php`: executable domain scenario.
- `config/lab-workflow-process-manager.php`: feature config.
- `tests/Feature/Levels/Level4/WorkflowProcessManagerLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/workflow-process-manager.blade.php`, `resources/css/features/workflow-process-manager.css`, `resources/js/features/workflow-process-manager.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_WORKFLOW_PROCESS_MANAGER_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=WorkflowProcessManagerLabTest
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
