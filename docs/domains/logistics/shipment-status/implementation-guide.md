# Hướng dẫn triển khai — Shipment Status Timeline

## 1. Đọc trước khi chạy

- Bài toán: Theo dõi trạng thái giao hàng từ nhiều carrier.
- Invariant: State không lùi vô lý và raw carrier event vẫn được giữ.
- Cơ chế final: adapter mapping + canonical state timeline.

## 2. Cấu trúc

```text
app/Labs/Domains/Logistics/ShipmentStatusLab.php
config/lab-shipment-status.php
resources/views/labs/intermediate/features/shipment-status.blade.php
resources/css/features/shipment-status.css
resources/js/features/shipment-status.js
tests/Feature/Domains/Logistics/ShipmentStatusLabTest.php
docs/domains/logistics/shipment-status/
```

## 3. Config/ENV

```dotenv
LAB_SHIPMENT_STATUS_ENABLED=true
LAB_SHIPMENT_STATUS_MODE=safe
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
php artisan test --filter=ShipmentStatusLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
