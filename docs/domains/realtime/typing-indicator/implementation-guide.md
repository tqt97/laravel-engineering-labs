# Hướng dẫn triển khai — Typing Indicator

## 1. Đọc trước khi chạy

- Bài toán: Hiển thị đang nhập mà không spam broadcast.
- Invariant: Typing state là ephemeral, có debounce và expiry.
- Cơ chế final: debounce + ephemeral TTL event.

## 2. Cấu trúc

```text
app/Labs/Domains/Realtime/TypingIndicatorLab.php
config/lab-typing-indicator.php
resources/views/labs/intermediate/features/typing-indicator.blade.php
resources/css/features/typing-indicator.css
resources/js/features/typing-indicator.js
tests/Feature/Domains/Realtime/TypingIndicatorLabTest.php
docs/domains/realtime/typing-indicator/
```

## 3. Config/ENV

```dotenv
LAB_TYPING_INDICATOR_ENABLED=true
LAB_TYPING_INDICATOR_MODE=safe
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
php artisan test --filter=TypingIndicatorLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
