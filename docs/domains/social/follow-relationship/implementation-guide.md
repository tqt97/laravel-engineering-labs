# Hướng dẫn triển khai — Follow Relationship

## 1. Đọc trước khi chạy

- Bài toán: Follow/unfollow không tạo duplicate relation.
- Invariant: Một follower-target chỉ có một active relationship.
- Cơ chế final: composite unique + idempotent command.

## 2. Cấu trúc

```text
app/Labs/Domains/Social/FollowRelationshipLab.php
config/lab-follow-relationship.php
resources/views/labs/intermediate/features/follow-relationship.blade.php
resources/css/features/follow-relationship.css
resources/js/features/follow-relationship.js
tests/Feature/Domains/Social/FollowRelationshipLabTest.php
docs/domains/social/follow-relationship/
```

## 3. Config/ENV

```dotenv
LAB_FOLLOW_RELATIONSHIP_ENABLED=true
LAB_FOLLOW_RELATIONSHIP_MODE=safe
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
php artisan test --filter=FollowRelationshipLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
