# Cancel long-running job

> Curriculum trung cấp · `feat/job-cancellation/final` · Phase **Final executable**

## Bài toán

User muốn dừng job nhưng worker đang xử lý hàng nghìn item.

## Invariant

**Cancellation chỉ có hiệu lực tại safe checkpoint và không rollback phần đã commit.**

## Mục tiêu phase

User muốn dừng job nhưng worker đang xử lý hàng nghìn item.

## Kiến thức chính

Cooperative cancellation, checkpoint.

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

Mở `http://localhost:8000/labs/intermediate/job-cancellation`.

## Theo dõi evolution

- Branch hiện tại: `feat/job-cancellation/final`
- Branch trước: `feat/job-cancellation/invariant-safe`
- Branch sau: `đây là final branch`

Đọc tài liệu đầy đủ tại `docs/intermediate/job-cancellation/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.
