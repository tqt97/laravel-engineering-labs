# Hướng dẫn triển khai — Sổ địa chỉ

## Structure

- `app/Labs/Level1/SoIaChiLab.php`: executable domain scenario.
- `config/lab-so-ia-chi.php`: feature config.
- `tests/Feature/Levels/Level1/SoIaChiLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/so-ia-chi.blade.php`, `resources/css/features/so-ia-chi.css`, `resources/js/features/so-ia-chi.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_SO_IA_CHI_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=SoIaChiLabTest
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
