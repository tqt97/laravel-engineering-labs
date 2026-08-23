# Hướng dẫn triển khai — Comment Threading

## 1. Đọc trước khi chạy

- Bài toán: Bình luận có reply nhiều cấp nhưng query vẫn kiểm soát được.
- Invariant: Parent phải thuộc cùng bài viết; depth có giới hạn.
- Cơ chế final: adjacency list + depth policy.

## 2. Cấu trúc

```text
app/Labs/Domains/Blog/CommentThreadingLab.php
config/lab-comment-threading.php
resources/views/labs/intermediate/features/comment-threading.blade.php
resources/css/features/comment-threading.css
resources/js/features/comment-threading.js
tests/Feature/Domains/Blog/CommentThreadingLabTest.php
docs/domains/blog/comment-threading/
```

## 3. Config/ENV

```dotenv
LAB_COMMENT_THREADING_ENABLED=true
LAB_COMMENT_THREADING_MODE=safe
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
php artisan test --filter=CommentThreadingLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
