# Hướng dẫn triển khai — Anti-corruption layer

## Structure

- `app/Labs/Level4/AntiCorruptionLayerLab.php`: executable domain scenario.
- `config/lab-anti-corruption-layer.php`: feature config.
- `tests/Feature/Levels/Level4/AntiCorruptionLayerLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/anti-corruption-layer.blade.php`, `resources/css/features/anti-corruption-layer.css`, `resources/js/features/anti-corruption-layer.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_ANTI_CORRUPTION_LAYER_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=AntiCorruptionLayerLabTest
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
