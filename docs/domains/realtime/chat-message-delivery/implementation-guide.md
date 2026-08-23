# Hướng dẫn triển khai — Chat Message Delivery

## 1. Đọc trước khi chạy

- Bài toán: Tin nhắn websocket reconnect có thể gửi/nhận lặp.
- Invariant: Client message id duy nhất và delivery có sequence.
- Cơ chế final: client idempotency key + monotonic sequence.

## 2. Cấu trúc

```text
app/Labs/Domains/Realtime/ChatMessageDeliveryLab.php
config/lab-chat-message-delivery.php
resources/views/labs/intermediate/features/chat-message-delivery.blade.php
resources/css/features/chat-message-delivery.css
resources/js/features/chat-message-delivery.js
tests/Feature/Domains/Realtime/ChatMessageDeliveryLabTest.php
docs/domains/realtime/chat-message-delivery/
```

## 3. Config/ENV

```dotenv
LAB_CHAT_MESSAGE_DELIVERY_ENABLED=true
LAB_CHAT_MESSAGE_DELIVERY_MODE=safe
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
php artisan test --filter=ChatMessageDeliveryLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
