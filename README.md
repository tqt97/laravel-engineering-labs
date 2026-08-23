# API request deduplication

> Curriculum trung cấp · `feat/api-deduplication/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Double-click hoặc retry client tạo side effect trùng.

## Invariant

**Cùng idempotency key + payload nhận cùng canonical response; payload khác phải conflict.**

## Mục tiêu phase

Double-click hoặc retry client tạo side effect trùng.

## Kiến thức chính

Idempotency middleware, fingerprint.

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

Mở `http://localhost:8000/labs/intermediate/api-deduplication`.

## Theo dõi evolution

- Branch hiện tại: `feat/api-deduplication/invariant-safe`
- Branch trước: `feat/api-deduplication/baseline`
- Branch sau: `feat/api-deduplication/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/api-deduplication/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.
