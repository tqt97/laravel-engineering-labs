# Hướng dẫn triển khai — Usage Metering

## 1. Đọc trước khi chạy

- Bài toán: Tính usage theo API/event với retry và duplicate.
- Invariant: Usage event có identity duy nhất và aggregation tái dựng được.
- Cơ chế final: idempotent meter event + aggregate projection.

## 2. Cấu trúc

```text
app/Labs/Domains/Saas/UsageMeteringLab.php
config/lab-usage-metering.php
resources/views/labs/intermediate/features/usage-metering.blade.php
resources/css/features/usage-metering.css
resources/js/features/usage-metering.js
tests/Feature/Domains/Saas/UsageMeteringLabTest.php
docs/domains/saas/usage-metering/
```

## 3. Config/ENV

```dotenv
LAB_USAGE_METERING_ENABLED=true
LAB_USAGE_METERING_MODE=safe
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
php artisan test --filter=UsageMeteringLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
