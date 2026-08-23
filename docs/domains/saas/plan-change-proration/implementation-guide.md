# Hướng dẫn triển khai — Plan Change Proration

## 1. Đọc trước khi chạy

- Bài toán: Upgrade/downgrade giữa chu kỳ cần tính tiền đúng.
- Invariant: Proration deterministic theo integer minor units và billing period.
- Cơ chế final: money value + proration policy.

## 2. Cấu trúc

```text
app/Labs/Domains/Saas/PlanChangeProrationLab.php
config/lab-plan-change-proration.php
resources/views/labs/intermediate/features/plan-change-proration.blade.php
resources/css/features/plan-change-proration.css
resources/js/features/plan-change-proration.js
tests/Feature/Domains/Saas/PlanChangeProrationLabTest.php
docs/domains/saas/plan-change-proration/
```

## 3. Config/ENV

```dotenv
LAB_PLAN_CHANGE_PRORATION_ENABLED=true
LAB_PLAN_CHANGE_PRORATION_MODE=safe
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
php artisan test --filter=PlanChangeProrationLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
