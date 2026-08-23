# Hướng dẫn triển khai — Subscription Seat Limit

## 1. Đọc trước khi chạy

- Bài toán: Workspace giới hạn số thành viên theo gói.
- Invariant: Active seats không vượt entitlement.
- Cơ chế final: entitlement policy + atomic seat allocation.

## 2. Cấu trúc

```text
app/Labs/Domains/Saas/SubscriptionSeatLimitLab.php
config/lab-subscription-seat-limit.php
resources/views/labs/intermediate/features/subscription-seat-limit.blade.php
resources/css/features/subscription-seat-limit.css
resources/js/features/subscription-seat-limit.js
tests/Feature/Domains/Saas/SubscriptionSeatLimitLabTest.php
docs/domains/saas/subscription-seat-limit/
```

## 3. Config/ENV

```dotenv
LAB_SUBSCRIPTION_SEAT_LIMIT_ENABLED=true
LAB_SUBSCRIPTION_SEAT_LIMIT_MODE=safe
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
php artisan test --filter=SubscriptionSeatLimitLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
