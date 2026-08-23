# Hướng dẫn triển khai — Category tree

## Structure

- `app/Labs/Level1/CategoryTreeLab.php`: executable domain scenario.
- `config/lab-category-tree.php`: feature config.
- `tests/Feature/Levels/Level1/CategoryTreeLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/category-tree.blade.php`, `resources/css/features/category-tree.css`, `resources/js/features/category-tree.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_CATEGORY_TREE_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=CategoryTreeLabTest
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
