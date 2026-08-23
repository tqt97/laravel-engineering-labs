# Hướng dẫn triển khai — Cart Price Refresh

## 1. Đọc trước khi chạy

- Bài toán: Giá trong giỏ thay đổi trước lúc checkout.
- Invariant: Checkout phải dùng snapshot giá đã được xác nhận, không tin giá client.
- Cơ chế final: price snapshot + revalidation policy.

## 2. Cấu trúc

```text
app/Labs/Domains/Ecommerce/CartPriceRefreshLab.php
config/lab-cart-price-refresh.php
resources/views/labs/intermediate/features/cart-price-refresh.blade.php
resources/css/features/cart-price-refresh.css
resources/js/features/cart-price-refresh.js
tests/Feature/Domains/Ecommerce/CartPriceRefreshLabTest.php
docs/domains/ecommerce/cart-price-refresh/
```

## 3. Config/ENV

```dotenv
LAB_CART_PRICE_REFRESH_ENABLED=true
LAB_CART_PRICE_REFRESH_MODE=safe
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
php artisan test --filter=CartPriceRefreshLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
