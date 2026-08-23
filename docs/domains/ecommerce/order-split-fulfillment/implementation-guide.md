# Hướng dẫn triển khai — Order Split Fulfillment

## 1. Đọc trước khi chạy

- Bài toán: Một đơn phải tách giao từ nhiều kho.
- Invariant: Tổng quantity fulfillment phải bằng quantity order line và không double ship.
- Cơ chế final: allocation ledger + idempotent fulfillment state.

## 2. Cấu trúc

```text
app/Labs/Domains/Ecommerce/OrderSplitFulfillmentLab.php
config/lab-order-split-fulfillment.php
resources/views/labs/intermediate/features/order-split-fulfillment.blade.php
resources/css/features/order-split-fulfillment.css
resources/js/features/order-split-fulfillment.js
tests/Feature/Domains/Ecommerce/OrderSplitFulfillmentLabTest.php
docs/domains/ecommerce/order-split-fulfillment/
```

## 3. Config/ENV

```dotenv
LAB_ORDER_SPLIT_FULFILLMENT_ENABLED=true
LAB_ORDER_SPLIT_FULFILLMENT_MODE=safe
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
php artisan test --filter=OrderSplitFulfillmentLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
