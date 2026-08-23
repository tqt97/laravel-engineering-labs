# Hướng dẫn triển khai — Medical Record Access Audit

## 1. Đọc trước khi chạy

- Bài toán: Mọi truy cập hồ sơ nhạy cảm cần audit.
- Invariant: Audit append-only có actor, reason, correlation id.
- Cơ chế final: policy + append-only audit trail.

## 2. Cấu trúc

```text
app/Labs/Domains/Healthcare/MedicalRecordAccessAuditLab.php
config/lab-medical-record-access-audit.php
resources/views/labs/intermediate/features/medical-record-access-audit.blade.php
resources/css/features/medical-record-access-audit.css
resources/js/features/medical-record-access-audit.js
tests/Feature/Domains/Healthcare/MedicalRecordAccessAuditLabTest.php
docs/domains/healthcare/medical-record-access-audit/
```

## 3. Config/ENV

```dotenv
LAB_MEDICAL_RECORD_ACCESS_AUDIT_ENABLED=true
LAB_MEDICAL_RECORD_ACCESS_AUDIT_MODE=safe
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
php artisan test --filter=MedicalRecordAccessAuditLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
