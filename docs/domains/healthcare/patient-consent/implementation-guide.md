# Hướng dẫn triển khai — Patient Consent Version

## 1. Đọc trước khi chạy

- Bài toán: Consent thay đổi theo version biểu mẫu.
- Invariant: Consent phải gắn exact document version và timestamp.
- Cơ chế final: versioned consent + immutable acceptance.

## 2. Cấu trúc

```text
app/Labs/Domains/Healthcare/PatientConsentLab.php
config/lab-patient-consent.php
resources/views/labs/intermediate/features/patient-consent.blade.php
resources/css/features/patient-consent.css
resources/js/features/patient-consent.js
tests/Feature/Domains/Healthcare/PatientConsentLabTest.php
docs/domains/healthcare/patient-consent/
```

## 3. Config/ENV

```dotenv
LAB_PATIENT_CONSENT_ENABLED=true
LAB_PATIENT_CONSENT_MODE=safe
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
php artisan test --filter=PatientConsentLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
