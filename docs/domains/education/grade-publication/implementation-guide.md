# Hướng dẫn triển khai — Grade Publication

## 1. Đọc trước khi chạy

- Bài toán: Điểm được chấm sửa nhưng chỉ publish khi duyệt.
- Invariant: Student chỉ thấy published grade version.
- Cơ chế final: draft/publish state + audit revision.

## 2. Cấu trúc

```text
app/Labs/Domains/Education/GradePublicationLab.php
config/lab-grade-publication.php
resources/views/labs/intermediate/features/grade-publication.blade.php
resources/css/features/grade-publication.css
resources/js/features/grade-publication.js
tests/Feature/Domains/Education/GradePublicationLabTest.php
docs/domains/education/grade-publication/
```

## 3. Config/ENV

```dotenv
LAB_GRADE_PUBLICATION_ENABLED=true
LAB_GRADE_PUBLICATION_MODE=safe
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
php artisan test --filter=GradePublicationLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
