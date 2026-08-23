# Hướng dẫn triển khai — Assignment Deadline

## 1. Đọc trước khi chạy

- Bài toán: Nộp bài sát deadline và có grace period.
- Invariant: Server time quyết định eligibility; submission immutable.
- Cơ chế final: deadline policy + immutable submission revision.

## 2. Cấu trúc

```text
app/Labs/Domains/Education/AssignmentDeadlineLab.php
config/lab-assignment-deadline.php
resources/views/labs/intermediate/features/assignment-deadline.blade.php
resources/css/features/assignment-deadline.css
resources/js/features/assignment-deadline.js
tests/Feature/Domains/Education/AssignmentDeadlineLabTest.php
docs/domains/education/assignment-deadline/
```

## 3. Config/ENV

```dotenv
LAB_ASSIGNMENT_DEADLINE_ENABLED=true
LAB_ASSIGNMENT_DEADLINE_MODE=safe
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
php artisan test --filter=AssignmentDeadlineLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
