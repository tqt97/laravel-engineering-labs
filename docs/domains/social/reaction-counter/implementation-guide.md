# Hướng dẫn triển khai — Reaction Counter

## 1. Đọc trước khi chạy

- Bài toán: Like/reaction nhiều request đồng thời làm lệch counter.
- Invariant: Reaction identity unique; counter là derived projection.
- Cơ chế final: unique reaction + projection rebuild.

## 2. Cấu trúc

```text
app/Labs/Domains/Social/ReactionCounterLab.php
config/lab-reaction-counter.php
resources/views/labs/intermediate/features/reaction-counter.blade.php
resources/css/features/reaction-counter.css
resources/js/features/reaction-counter.js
tests/Feature/Domains/Social/ReactionCounterLabTest.php
docs/domains/social/reaction-counter/
```

## 3. Config/ENV

```dotenv
LAB_REACTION_COUNTER_ENABLED=true
LAB_REACTION_COUNTER_MODE=safe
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
php artisan test --filter=ReactionCounterLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
