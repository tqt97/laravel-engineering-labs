# Hướng dẫn triển khai — CQRS read model

## Structure

- `app/Labs/Level4/CqrsReadModelLab.php`: executable domain scenario.
- `config/lab-cqrs-read-model.php`: feature config.
- `tests/Feature/Levels/Level4/CqrsReadModelLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/cqrs-read-model.blade.php`, `resources/css/features/cqrs-read-model.css`, `resources/js/features/cqrs-read-model.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_CQRS_READ_MODEL_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=CqrsReadModelLabTest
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
