# Hướng dẫn triển khai — Bank Reconciliation

## 1. Đọc trước khi chạy

- Bài toán: Đối soát giao dịch ngân hàng với payment nội bộ.
- Invariant: Match có evidence; unmatched không bị tự động bỏ qua.
- Cơ chế final: reconciliation matcher + exception queue.

## 2. Cấu trúc

```text
app/Labs/Domains/Finance/BankStatementReconciliationLab.php
config/lab-bank-statement-reconciliation.php
resources/views/labs/intermediate/features/bank-statement-reconciliation.blade.php
resources/css/features/bank-statement-reconciliation.css
resources/js/features/bank-statement-reconciliation.js
tests/Feature/Domains/Finance/BankStatementReconciliationLabTest.php
docs/domains/finance/bank-statement-reconciliation/
```

## 3. Config/ENV

```dotenv
LAB_BANK_STATEMENT_RECONCILIATION_ENABLED=true
LAB_BANK_STATEMENT_RECONCILIATION_MODE=safe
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
php artisan test --filter=BankStatementReconciliationLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
