# Hướng dẫn triển khai — Scheduled Publishing

## 1. Đọc trước khi chạy

- Bài toán: Bài viết tự publish đúng thời điểm dù scheduler chạy lặp.
- Invariant: Một schedule chỉ publish một lần.
- Cơ chế final: state transition + idempotent scheduler claim.

## 2. Cấu trúc

```text
app/Labs/Domains/Blog/ScheduledPublishingLab.php
config/lab-scheduled-publishing.php
resources/views/labs/intermediate/features/scheduled-publishing.blade.php
resources/css/features/scheduled-publishing.css
resources/js/features/scheduled-publishing.js
tests/Feature/Domains/Blog/ScheduledPublishingLabTest.php
docs/domains/blog/scheduled-publishing/
```

## 3. Config/ENV

```dotenv
LAB_SCHEDULED_PUBLISHING_ENABLED=true
LAB_SCHEDULED_PUBLISHING_MODE=safe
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
php artisan test --filter=ScheduledPublishingLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
