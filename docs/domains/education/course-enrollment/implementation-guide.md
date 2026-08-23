# Hướng dẫn triển khai — Course Enrollment Capacity

## 1. Đọc trước khi chạy

- Bài toán: Khóa học giới hạn số học viên.
- Invariant: Enrollment confirmed không vượt capacity.
- Cơ chế final: atomic capacity + waitlist.

## 2. Cấu trúc

```text
app/Labs/Domains/Education/CourseEnrollmentLab.php
config/lab-course-enrollment.php
resources/views/labs/intermediate/features/course-enrollment.blade.php
resources/css/features/course-enrollment.css
resources/js/features/course-enrollment.js
tests/Feature/Domains/Education/CourseEnrollmentLabTest.php
docs/domains/education/course-enrollment/
```

## 3. Config/ENV

```dotenv
LAB_COURSE_ENROLLMENT_ENABLED=true
LAB_COURSE_ENROLLMENT_MODE=safe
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
php artisan test --filter=CourseEnrollmentLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
