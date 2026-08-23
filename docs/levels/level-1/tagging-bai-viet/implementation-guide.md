# Hướng dẫn triển khai — Tagging bài viết

## Structure

- `app/Labs/Level1/TaggingBaiVietLab.php`: executable domain scenario.
- `config/lab-tagging-bai-viet.php`: feature config.
- `tests/Feature/Levels/Level1/TaggingBaiVietLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/tagging-bai-viet.blade.php`, `resources/css/features/tagging-bai-viet.css`, `resources/js/features/tagging-bai-viet.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_TAGGING_BAI_VIET_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=TaggingBaiVietLabTest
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
