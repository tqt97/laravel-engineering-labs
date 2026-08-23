# Hướng dẫn triển khai — Marketplace Commission

## 1. Đọc trước khi chạy

- Bài toán: Phí nền tảng khác theo seller/category/campaign.
- Invariant: Commission snapshot phải deterministic tại order time.
- Cơ chế final: strategy + immutable fee snapshot.

## 2. Cấu trúc

```text
app/Labs/Domains/Marketplace/CommissionCalculationLab.php
config/lab-commission-calculation.php
resources/views/labs/intermediate/features/commission-calculation.blade.php
resources/css/features/commission-calculation.css
resources/js/features/commission-calculation.js
tests/Feature/Domains/Marketplace/CommissionCalculationLabTest.php
docs/domains/marketplace/commission-calculation/
```

## 3. Config/ENV

```dotenv
LAB_COMMISSION_CALCULATION_ENABLED=true
LAB_COMMISSION_CALCULATION_MODE=safe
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
php artisan test --filter=CommissionCalculationLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
