# Hướng dẫn triển khai — API token scopes

## Structure

- `app/Labs/Level2/ApiTokenScopesLab.php`: executable domain scenario.
- `config/lab-api-token-scopes.php`: feature config.
- `tests/Feature/Levels/Level2/ApiTokenScopesLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/api-token-scopes.blade.php`, `resources/css/features/api-token-scopes.css`, `resources/js/features/api-token-scopes.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_API_TOKEN_SCOPES_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=ApiTokenScopesLabTest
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
