# Hướng dẫn triển khai — Social Feed Fanout

## 1. Đọc trước khi chạy

- Bài toán: Fanout bài viết cho nhiều follower.
- Invariant: Delivery at-least-once nhưng feed item không duplicate.
- Cơ chế final: outbox + idempotent fanout consumer.

## 2. Cấu trúc

```text
app/Labs/Domains/Social/FeedFanoutLab.php
config/lab-feed-fanout.php
resources/views/labs/intermediate/features/feed-fanout.blade.php
resources/css/features/feed-fanout.css
resources/js/features/feed-fanout.js
tests/Feature/Domains/Social/FeedFanoutLabTest.php
docs/domains/social/feed-fanout/
```

## 3. Config/ENV

```dotenv
LAB_FEED_FANOUT_ENABLED=true
LAB_FEED_FANOUT_MODE=safe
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
php artisan test --filter=FeedFanoutLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
