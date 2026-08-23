# Hướng dẫn triển khai — Monthly Accounting Close

## 1. Đọc trước khi chạy

- Bài toán: Khóa kỳ kế toán nhưng vẫn có correction.
- Invariant: Không mutate kỳ đã close; correction đi kỳ mở bằng adjustment.
- Cơ chế final: period lock + compensating journal.

## 2. Cấu trúc

```text
app/Labs/Domains/Finance/MonthlyClosingLab.php
config/lab-monthly-closing.php
resources/views/labs/intermediate/features/monthly-closing.blade.php
resources/css/features/monthly-closing.css
resources/js/features/monthly-closing.js
tests/Feature/Domains/Finance/MonthlyClosingLabTest.php
docs/domains/finance/monthly-closing/
```

## 3. Config/ENV

```dotenv
LAB_MONTHLY_CLOSING_ENABLED=true
LAB_MONTHLY_CLOSING_MODE=safe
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
php artisan test --filter=MonthlyClosingLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
