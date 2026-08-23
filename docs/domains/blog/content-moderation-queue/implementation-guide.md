# Hướng dẫn triển khai — Content Moderation Queue

## 1. Đọc trước khi chạy

- Bài toán: Bài/comment cần duyệt với nhiều moderator đồng thời.
- Invariant: Một item không bị hai moderator xử lý trái ngược.
- Cơ chế final: claim lease + moderation state machine.

## 2. Cấu trúc

```text
app/Labs/Domains/Blog/ContentModerationQueueLab.php
config/lab-content-moderation-queue.php
resources/views/labs/intermediate/features/content-moderation-queue.blade.php
resources/css/features/content-moderation-queue.css
resources/js/features/content-moderation-queue.js
tests/Feature/Domains/Blog/ContentModerationQueueLabTest.php
docs/domains/blog/content-moderation-queue/
```

## 3. Config/ENV

```dotenv
LAB_CONTENT_MODERATION_QUEUE_ENABLED=true
LAB_CONTENT_MODERATION_QUEUE_MODE=safe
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
php artisan test --filter=ContentModerationQueueLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
