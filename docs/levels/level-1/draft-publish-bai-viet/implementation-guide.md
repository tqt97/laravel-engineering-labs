# Hướng dẫn triển khai — Draft/Publish bài viết

## Structure

- `app/Labs/Level1/DraftPublishBaiVietLab.php`: executable domain scenario.
- `config/lab-draft-publish-bai-viet.php`: feature config.
- `tests/Feature/Levels/Level1/DraftPublishBaiVietLabTest.php`: feature contract test.
- `resources/views/labs/intermediate/features/draft-publish-bai-viet.blade.php`, `resources/css/features/draft-publish-bai-viet.css`, `resources/js/features/draft-publish-bai-viet.js`: UI extension kế thừa shared Lab Portal.
- `database/migrations`: chỉ xuất hiện khi feature sở hữu relational state.

## ENV

`LAB_DRAFT_PUBLISH_BAI_VIET_ENABLED=true`

## Chạy code

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test --filter=DraftPublishBaiVietLabTest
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
