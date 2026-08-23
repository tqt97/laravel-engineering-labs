# Hướng dẫn triển khai — Product Variant Stock

## 1. Đọc trước khi chạy

- Bài toán: Quản lý tồn kho theo SKU/biến thể mà không bán nhầm biến thể.
- Invariant: Mỗi SKU có tồn kho độc lập và không được âm.
- Cơ chế final: composite business key + atomic stock mutation.

## 2. Cấu trúc

```text
app/Labs/Domains/Ecommerce/ProductVariantStockLab.php
config/lab-product-variant-stock.php
resources/views/labs/intermediate/features/product-variant-stock.blade.php
resources/css/features/product-variant-stock.css
resources/js/features/product-variant-stock.js
tests/Feature/Domains/Ecommerce/ProductVariantStockLabTest.php
docs/domains/ecommerce/product-variant-stock/
```

## 3. Config/ENV

```dotenv
LAB_PRODUCT_VARIANT_STOCK_ENABLED=true
LAB_PRODUCT_VARIANT_STOCK_MODE=safe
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
php artisan test --filter=ProductVariantStockLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
