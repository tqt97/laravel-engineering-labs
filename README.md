# Bulk delete có undo window

> Curriculum trung cấp · `feat/bulk-delete-undo/invariant-safe` · Phase **Invariant-safe**

## Bài toán

User xóa nhầm hàng trăm record cần cơ hội hoàn tác có giới hạn.

## Invariant

**Undo chỉ phục hồi batch còn trong window và không phá record đã bị thay đổi sau delete.**

## Mục tiêu phase

User xóa nhầm hàng trăm record cần cơ hội hoàn tác có giới hạn.

## Kiến thức chính

Soft delete batch, undo token, expiry.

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

Mở `http://localhost:8000/labs/intermediate/bulk-delete-undo`.

## Theo dõi evolution

- Branch hiện tại: `feat/bulk-delete-undo/invariant-safe`
- Branch trước: `feat/bulk-delete-undo/baseline`
- Branch sau: `feat/bulk-delete-undo/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/bulk-delete-undo/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.
