# Login lockout chống brute force

> Curriculum trung cấp · `feat/login-lockout/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Sai password liên tục tạo bề mặt brute-force.

## Invariant

**Sau ngưỡng failure trong cửa sổ thời gian, login bị khóa tạm và có audit evidence.**

## Mục tiêu phase

Sai password liên tục tạo bề mặt brute-force.

## Kiến thức chính

Rate limit, sliding window, audit.

## Chạy UI

Sau khi cài dependency và migrate:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run dev
php artisan serve
```

Mở `http://localhost:8000/labs/intermediate/login-lockout`.

## Theo dõi evolution

- Branch hiện tại: `feat/login-lockout/invariant-safe`
- Branch trước: `feat/login-lockout/baseline`
- Branch sau: `feat/login-lockout/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/login-lockout/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.
