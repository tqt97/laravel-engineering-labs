# Hướng dẫn triển khai — Product Price History

## 1. Đọc trước khi chạy

- Bài toán: Lưu lịch sử thay đổi giá để hiển thị và audit đúng.
- Invariant: Khoảng hiệu lực giá không được mơ hồ cho cùng SKU.
- Cơ chế final: effective-dated rows + immutable history.

## 2. Cấu trúc

```text
app/Labs/Domains/Ecommerce/ProductPriceHistoryLab.php
config/lab-product-price-history.php
resources/views/labs/intermediate/features/product-price-history.blade.php
resources/css/features/product-price-history.css
resources/js/features/product-price-history.js
tests/Feature/Domains/Ecommerce/ProductPriceHistoryLabTest.php
docs/domains/ecommerce/product-price-history/
```

## 3. Config/ENV

```dotenv
LAB_PRODUCT_PRICE_HISTORY_ENABLED=true
LAB_PRODUCT_PRICE_HISTORY_MODE=safe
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
php artisan test --filter=ProductPriceHistoryLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
