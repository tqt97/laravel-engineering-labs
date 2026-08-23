# Hướng dẫn triển khai — Seller Payout Batch

## 1. Đọc trước khi chạy

- Bài toán: Gom nhiều khoản phải trả thành payout batch.
- Invariant: Một payable item chỉ thuộc tối đa một successful payout.
- Cơ chế final: claim batch + idempotent payout reconciliation.

## 2. Cấu trúc

```text
app/Labs/Domains/Marketplace/SellerPayoutBatchLab.php
config/lab-seller-payout-batch.php
resources/views/labs/intermediate/features/seller-payout-batch.blade.php
resources/css/features/seller-payout-batch.css
resources/js/features/seller-payout-batch.js
tests/Feature/Domains/Marketplace/SellerPayoutBatchLabTest.php
docs/domains/marketplace/seller-payout-batch/
```

## 3. Config/ENV

```dotenv
LAB_SELLER_PAYOUT_BATCH_ENABLED=true
LAB_SELLER_PAYOUT_BATCH_MODE=safe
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
php artisan test --filter=SellerPayoutBatchLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
