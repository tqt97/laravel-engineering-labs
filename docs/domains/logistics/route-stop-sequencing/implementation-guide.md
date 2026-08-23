# Hướng dẫn triển khai — Route Stop Sequencing

## 1. Đọc trước khi chạy

- Bài toán: Điều phối nhiều điểm giao theo route version.
- Invariant: Driver chỉ nhận một active route version và stop order ổn định.
- Cơ chế final: versioned route plan + acknowledgement.

## 2. Cấu trúc

```text
app/Labs/Domains/Logistics/RouteStopSequencingLab.php
config/lab-route-stop-sequencing.php
resources/views/labs/intermediate/features/route-stop-sequencing.blade.php
resources/css/features/route-stop-sequencing.css
resources/js/features/route-stop-sequencing.js
tests/Feature/Domains/Logistics/RouteStopSequencingLabTest.php
docs/domains/logistics/route-stop-sequencing/
```

## 3. Config/ENV

```dotenv
LAB_ROUTE_STOP_SEQUENCING_ENABLED=true
LAB_ROUTE_STOP_SEQUENCING_MODE=safe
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
php artisan test --filter=RouteStopSequencingLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
