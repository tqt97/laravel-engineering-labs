# Hướng dẫn triển khai — Escrow Release

## 1. Đọc trước khi chạy

- Bài toán: Tiền giữ lại đến khi giao hàng/đủ điều kiện.
- Invariant: Release/refund không được vượt escrow balance.
- Cơ chế final: ledger + guarded state transition.

## 2. Cấu trúc

```text
app/Labs/Domains/Marketplace/EscrowReleaseLab.php
config/lab-escrow-release.php
resources/views/labs/intermediate/features/escrow-release.blade.php
resources/css/features/escrow-release.css
resources/js/features/escrow-release.js
tests/Feature/Domains/Marketplace/EscrowReleaseLabTest.php
docs/domains/marketplace/escrow-release/
```

## 3. Config/ENV

```dotenv
LAB_ESCROW_RELEASE_ENABLED=true
LAB_ESCROW_RELEASE_MODE=safe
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
php artisan test --filter=EscrowReleaseLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
