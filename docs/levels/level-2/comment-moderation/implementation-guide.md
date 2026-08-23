# Hướng dẫn triển khai — Comment moderation

## Structure

- `app/Labs/Level2/CommentModerationLab.php`: executable domain scenario.
- `config/lab-comment-moderation.php`: feature config.
- `tests/Feature/Levels/Level2/CommentModerationLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/comment-moderation.blade.php`, `resources/css/features/comment-moderation.css`, `resources/js/features/comment-moderation.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_COMMENT_MODERATION_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=CommentModerationLabTest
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
