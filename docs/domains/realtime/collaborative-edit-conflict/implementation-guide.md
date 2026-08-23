# Hướng dẫn triển khai — Collaborative Edit Conflict

## 1. Đọc trước khi chạy

- Bài toán: Hai user sửa cùng tài liệu realtime.
- Invariant: Không silently overwrite revision mới hơn.
- Cơ chế final: optimistic version + conflict evidence.

## 2. Cấu trúc

```text
app/Labs/Domains/Realtime/CollaborativeEditConflictLab.php
config/lab-collaborative-edit-conflict.php
resources/views/labs/intermediate/features/collaborative-edit-conflict.blade.php
resources/css/features/collaborative-edit-conflict.css
resources/js/features/collaborative-edit-conflict.js
tests/Feature/Domains/Realtime/CollaborativeEditConflictLabTest.php
docs/domains/realtime/collaborative-edit-conflict/
```

## 3. Config/ENV

```dotenv
LAB_COLLABORATIVE_EDIT_CONFLICT_ENABLED=true
LAB_COLLABORATIVE_EDIT_CONFLICT_MODE=safe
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
php artisan test --filter=CollaborativeEditConflictLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
