# Hướng dẫn triển khai — Post Revision History

## 1. Đọc trước khi chạy

- Bài toán: Editor cần xem và khôi phục phiên bản bài viết.
- Invariant: Revision đã publish là immutable và restore tạo revision mới.
- Cơ chế final: immutable revision + current pointer.

## 2. Cấu trúc

```text
app/Labs/Domains/Blog/PostRevisionHistoryLab.php
config/lab-post-revision-history.php
resources/views/labs/intermediate/features/post-revision-history.blade.php
resources/css/features/post-revision-history.css
resources/js/features/post-revision-history.js
tests/Feature/Domains/Blog/PostRevisionHistoryLabTest.php
docs/domains/blog/post-revision-history/
```

## 3. Config/ENV

```dotenv
LAB_POST_REVISION_HISTORY_ENABLED=true
LAB_POST_REVISION_HISTORY_MODE=safe
```

## 4. Chạy

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

## 5. Test và review

```bash
php artisan test --filter=PostRevisionHistoryLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
