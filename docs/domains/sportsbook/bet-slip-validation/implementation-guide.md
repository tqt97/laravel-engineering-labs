# Hướng dẫn triển khai — Bet Slip Validation

## 1. Đọc trước khi chạy

- Bài toán: Phiếu dự đoán nhiều lựa chọn phải validate trước khi chấp nhận.
- Invariant: Selection phải đang mở và stake hợp lệ tại thời điểm accept.
- Cơ chế final: validation pipeline + immutable accepted snapshot.

## 2. Cấu trúc

```text
app/Labs/Domains/Sportsbook/BetSlipValidationLab.php
config/lab-bet-slip-validation.php
resources/views/labs/intermediate/features/bet-slip-validation.blade.php
resources/css/features/bet-slip-validation.css
resources/js/features/bet-slip-validation.js
tests/Feature/Domains/Sportsbook/BetSlipValidationLabTest.php
docs/domains/sportsbook/bet-slip-validation/
```

## 3. Config/ENV

```dotenv
LAB_BET_SLIP_VALIDATION_ENABLED=true
LAB_BET_SLIP_VALIDATION_MODE=safe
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
php artisan test --filter=BetSlipValidationLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
