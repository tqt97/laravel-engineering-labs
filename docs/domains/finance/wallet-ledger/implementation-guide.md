# Hướng dẫn triển khai — Wallet Ledger

## 1. Đọc trước khi chạy

- Bài toán: Ví tiền có credit/debit/refund đồng thời.
- Invariant: Balance suy ra từ append-only ledger; entry idempotent.
- Cơ chế final: double-entry-like ledger + idempotency key.

## 2. Cấu trúc

```text
app/Labs/Domains/Finance/WalletLedgerLab.php
config/lab-wallet-ledger.php
resources/views/labs/intermediate/features/wallet-ledger.blade.php
resources/css/features/wallet-ledger.css
resources/js/features/wallet-ledger.js
tests/Feature/Domains/Finance/WalletLedgerLabTest.php
docs/domains/finance/wallet-ledger/
```

## 3. Config/ENV

```dotenv
LAB_WALLET_LEDGER_ENABLED=true
LAB_WALLET_LEDGER_MODE=safe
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
php artisan test --filter=WalletLedgerLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
