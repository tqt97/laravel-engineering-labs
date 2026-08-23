# Hướng dẫn triển khai — Proof Of Delivery

## 1. Đọc trước khi chạy

- Bài toán: Ảnh/chữ ký giao hàng phải gắn đúng shipment.
- Invariant: Proof immutable, có actor/time/hash và không overwrite.
- Cơ chế final: immutable evidence record + object storage reference.

## 2. Cấu trúc

```text
app/Labs/Domains/Logistics/ProofOfDeliveryLab.php
config/lab-proof-of-delivery.php
resources/views/labs/intermediate/features/proof-of-delivery.blade.php
resources/css/features/proof-of-delivery.css
resources/js/features/proof-of-delivery.js
tests/Feature/Domains/Logistics/ProofOfDeliveryLabTest.php
docs/domains/logistics/proof-of-delivery/
```

## 3. Config/ENV

```dotenv
LAB_PROOF_OF_DELIVERY_ENABLED=true
LAB_PROOF_OF_DELIVERY_MODE=safe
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
php artisan test --filter=ProofOfDeliveryLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
