# Hướng dẫn triển khai — Seller Product Approval

## 1. Đọc trước khi chạy

- Bài toán: Sản phẩm seller phải duyệt trước khi public.
- Invariant: Chỉ approved version được public; edit tạo pending revision.
- Cơ chế final: approval state + versioned listing.

## 2. Cấu trúc

```text
app/Labs/Domains/Marketplace/SellerProductApprovalLab.php
config/lab-seller-product-approval.php
resources/views/labs/intermediate/features/seller-product-approval.blade.php
resources/css/features/seller-product-approval.css
resources/js/features/seller-product-approval.js
tests/Feature/Domains/Marketplace/SellerProductApprovalLabTest.php
docs/domains/marketplace/seller-product-approval/
```

## 3. Config/ENV

```dotenv
LAB_SELLER_PRODUCT_APPROVAL_ENABLED=true
LAB_SELLER_PRODUCT_APPROVAL_MODE=safe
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
php artisan test --filter=SellerProductApprovalLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
