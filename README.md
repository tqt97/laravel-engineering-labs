# Unread counter nhiều thiết bị

> Curriculum trung cấp · `feat/unread-counter/final` · Phase **Final executable**

## Bài toán

Counter materialized có thể lệch khi nhiều device mark-read đồng thời.

## Invariant

**Counter không âm và có đường reconciliation từ source of truth.**

## Mục tiêu phase

Counter materialized có thể lệch khi nhiều device mark-read đồng thời.

## Kiến thức chính

Materialized counter, reconciliation.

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

Mở `http://localhost:8000/labs/intermediate/unread-counter`.

## Theo dõi evolution

- Branch hiện tại: `feat/unread-counter/final`
- Branch trước: `feat/unread-counter/invariant-safe`
- Branch sau: `đây là final branch`

Đọc tài liệu đầy đủ tại `docs/intermediate/unread-counter/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.
