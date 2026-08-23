# Hướng dẫn triển khai — Content Report Moderation

## 1. Đọc trước khi chạy

- Bài toán: Nhiều report cho cùng content cần gom và xử lý.
- Invariant: Report riêng được giữ, moderation case có state canonical.
- Cơ chế final: aggregation case + moderation workflow.

## 2. Cấu trúc

```text
app/Labs/Domains/Social/ContentReportModerationLab.php
config/lab-content-report-moderation.php
resources/views/labs/intermediate/features/content-report-moderation.blade.php
resources/css/features/content-report-moderation.css
resources/js/features/content-report-moderation.js
tests/Feature/Domains/Social/ContentReportModerationLabTest.php
docs/domains/social/content-report-moderation/
```

## 3. Config/ENV

```dotenv
LAB_CONTENT_REPORT_MODERATION_ENABLED=true
LAB_CONTENT_REPORT_MODERATION_MODE=safe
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
php artisan test --filter=ContentReportModerationLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
