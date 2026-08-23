# Hướng dẫn triển khai — Delivery Slot Capacity

## 1. Đọc trước khi chạy

- Bài toán: Mỗi khung giờ giao có giới hạn capacity.
- Invariant: Confirmed reservations không vượt slot capacity.
- Cơ chế final: atomic capacity reservation + expiry.

## 2. Cấu trúc

```text
app/Labs/Domains/Logistics/DeliverySlotCapacityLab.php
config/lab-delivery-slot-capacity.php
resources/views/labs/intermediate/features/delivery-slot-capacity.blade.php
resources/css/features/delivery-slot-capacity.css
resources/js/features/delivery-slot-capacity.js
tests/Feature/Domains/Logistics/DeliverySlotCapacityLabTest.php
docs/domains/logistics/delivery-slot-capacity/
```

## 3. Config/ENV

```dotenv
LAB_DELIVERY_SLOT_CAPACITY_ENABLED=true
LAB_DELIVERY_SLOT_CAPACITY_MODE=safe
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
php artisan test --filter=DeliverySlotCapacityLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
