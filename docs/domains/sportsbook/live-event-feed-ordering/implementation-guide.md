# Hướng dẫn triển khai — Live Event Feed Ordering

## 1. Đọc trước khi chạy

- Bài toán: Feed sự kiện realtime đến trễ hoặc sai thứ tự.
- Invariant: Projection chỉ tiến theo event version và phát hiện gap.
- Cơ chế final: ordered event projection + gap recovery.

## 2. Cấu trúc

```text
app/Labs/Domains/Sportsbook/LiveEventFeedOrderingLab.php
config/lab-live-event-feed-ordering.php
resources/views/labs/intermediate/features/live-event-feed-ordering.blade.php
resources/css/features/live-event-feed-ordering.css
resources/js/features/live-event-feed-ordering.js
tests/Feature/Domains/Sportsbook/LiveEventFeedOrderingLabTest.php
docs/domains/sportsbook/live-event-feed-ordering/
```

## 3. Config/ENV

```dotenv
LAB_LIVE_EVENT_FEED_ORDERING_ENABLED=true
LAB_LIVE_EVENT_FEED_ORDERING_MODE=safe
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
php artisan test --filter=LiveEventFeedOrderingLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
