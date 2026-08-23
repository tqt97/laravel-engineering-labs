# Hướng dẫn triển khai — Appointment Reminder

## 1. Đọc trước khi chạy

- Bài toán: Nhắc lịch khám qua nhiều kênh.
- Invariant: Mỗi appointment/reminder window chỉ gửi một notification canonical.
- Cơ chế final: dedupe key + notification schedule.

## 2. Cấu trúc

```text
app/Labs/Domains/Healthcare/AppointmentReminderLab.php
config/lab-appointment-reminder.php
resources/views/labs/intermediate/features/appointment-reminder.blade.php
resources/css/features/appointment-reminder.css
resources/js/features/appointment-reminder.js
tests/Feature/Domains/Healthcare/AppointmentReminderLabTest.php
docs/domains/healthcare/appointment-reminder/
```

## 3. Config/ENV

```dotenv
LAB_APPOINTMENT_REMINDER_ENABLED=true
LAB_APPOINTMENT_REMINDER_MODE=safe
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
php artisan test --filter=AppointmentReminderLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
