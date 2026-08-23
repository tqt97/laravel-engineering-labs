# Hướng dẫn triển khai — Live Stream Session

## 1. Đọc trước khi chạy

- Bài toán: Quản lý live session start/stop/reconnect.
- Invariant: Một channel chỉ có một active session lease.
- Cơ chế final: lease + fencing token + heartbeat.

## 2. Cấu trúc

```text
app/Labs/Domains/Media/LiveStreamSessionLab.php
config/lab-live-stream-session.php
resources/views/labs/intermediate/features/live-stream-session.blade.php
resources/css/features/live-stream-session.css
resources/js/features/live-stream-session.js
tests/Feature/Domains/Media/LiveStreamSessionLabTest.php
docs/domains/media/live-stream-session/
```

## 3. Config/ENV

```dotenv
LAB_LIVE_STREAM_SESSION_ENABLED=true
LAB_LIVE_STREAM_SESSION_MODE=safe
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
php artisan test --filter=LiveStreamSessionLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
