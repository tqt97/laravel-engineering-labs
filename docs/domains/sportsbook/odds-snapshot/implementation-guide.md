# Hướng dẫn triển khai — Odds Snapshot

## 1. Đọc trước khi chạy

- Bài toán: Tỷ lệ thay đổi giữa lúc user xem và xác nhận phiếu.
- Invariant: Phiếu đã accept phải gắn đúng odds version đã xác nhận.
- Cơ chế final: versioned odds snapshot + compare-and-confirm.

## 2. Cấu trúc

```text
app/Labs/Domains/Sportsbook/OddsSnapshotLab.php
config/lab-odds-snapshot.php
resources/views/labs/intermediate/features/odds-snapshot.blade.php
resources/css/features/odds-snapshot.css
resources/js/features/odds-snapshot.js
tests/Feature/Domains/Sportsbook/OddsSnapshotLabTest.php
docs/domains/sportsbook/odds-snapshot/
```

## 3. Config/ENV

```dotenv
LAB_ODDS_SNAPSHOT_ENABLED=true
LAB_ODDS_SNAPSHOT_MODE=safe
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
php artisan test --filter=OddsSnapshotLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
