# Hướng dẫn triển khai — Realtime Presence Room

## 1. Đọc trước khi chạy

- Bài toán: Hiển thị ai đang online trong phòng realtime.
- Invariant: Presence có TTL; disconnect mất event vẫn phải tự hết hạn.
- Cơ chế final: heartbeat + TTL presence set.

## 2. Cấu trúc

```text
app/Labs/Domains/Realtime/PresenceRoomLab.php
config/lab-presence-room.php
resources/views/labs/intermediate/features/presence-room.blade.php
resources/css/features/presence-room.css
resources/js/features/presence-room.js
tests/Feature/Domains/Realtime/PresenceRoomLabTest.php
docs/domains/realtime/presence-room/
```

## 3. Config/ENV

```dotenv
LAB_PRESENCE_ROOM_ENABLED=true
LAB_PRESENCE_ROOM_MODE=safe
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
php artisan test --filter=PresenceRoomLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
