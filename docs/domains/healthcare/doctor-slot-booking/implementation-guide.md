# Hướng dẫn triển khai — Doctor Slot Booking

## 1. Đọc trước khi chạy

- Bài toán: Nhiều bệnh nhân đặt cùng slot bác sĩ.
- Invariant: Một doctor/time slot chỉ có một booking active.
- Cơ chế final: unique/exclusion constraint + transaction.

## 2. Cấu trúc

```text
app/Labs/Domains/Healthcare/DoctorSlotBookingLab.php
config/lab-doctor-slot-booking.php
resources/views/labs/intermediate/features/doctor-slot-booking.blade.php
resources/css/features/doctor-slot-booking.css
resources/js/features/doctor-slot-booking.js
tests/Feature/Domains/Healthcare/DoctorSlotBookingLabTest.php
docs/domains/healthcare/doctor-slot-booking/
```

## 3. Config/ENV

```dotenv
LAB_DOCTOR_SLOT_BOOKING_ENABLED=true
LAB_DOCTOR_SLOT_BOOKING_MODE=safe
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
php artisan test --filter=DoctorSlotBookingLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
