# Hướng dẫn triển khai — Settlement Ledger

## 1. Đọc trước khi chạy

- Bài toán: Kết quả sự kiện có thể được settle, void hoặc corrected.
- Invariant: Mỗi settlement tạo ledger entry bù trừ; không sửa số dư trực tiếp.
- Cơ chế final: append-only ledger + compensating entry.

## 2. Cấu trúc

```text
app/Labs/Domains/Sportsbook/SettlementLedgerLab.php
config/lab-settlement-ledger.php
resources/views/labs/intermediate/features/settlement-ledger.blade.php
resources/css/features/settlement-ledger.css
resources/js/features/settlement-ledger.js
tests/Feature/Domains/Sportsbook/SettlementLedgerLabTest.php
docs/domains/sportsbook/settlement-ledger/
```

## 3. Config/ENV

```dotenv
LAB_SETTLEMENT_LEDGER_ENABLED=true
LAB_SETTLEMENT_LEDGER_MODE=safe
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
php artisan test --filter=SettlementLedgerLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
