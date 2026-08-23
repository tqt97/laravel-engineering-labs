# Hướng dẫn triển khai — Expense Approval

## 1. Đọc trước khi chạy

- Bài toán: Chi phí theo hạn mức cần cấp duyệt khác nhau.
- Invariant: Không reimburse trước khi đủ approval theo policy snapshot.
- Cơ chế final: approval policy + immutable decision trail.

## 2. Cấu trúc

```text
app/Labs/Domains/Finance/ExpenseApprovalLab.php
config/lab-expense-approval.php
resources/views/labs/intermediate/features/expense-approval.blade.php
resources/css/features/expense-approval.css
resources/js/features/expense-approval.js
tests/Feature/Domains/Finance/ExpenseApprovalLabTest.php
docs/domains/finance/expense-approval/
```

## 3. Config/ENV

```dotenv
LAB_EXPENSE_APPROVAL_ENABLED=true
LAB_EXPENSE_APPROVAL_MODE=safe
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
php artisan test --filter=ExpenseApprovalLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
