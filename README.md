# Webhook replay & out-of-order

> Curriculum trung cấp · `feat/webhook-ordering/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Event cũ hoặc duplicate có thể ghi đè state mới.

## Invariant

**Mỗi event id xử lý một lần và version thấp hơn không được rollback aggregate state.**

## Mục tiêu phase

Event cũ hoặc duplicate có thể ghi đè state mới.

## Kiến thức chính

Inbox, dedupe, ordering policy.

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

Mở `http://localhost:8000/labs/intermediate/webhook-ordering`.

## Theo dõi evolution

- Branch hiện tại: `feat/webhook-ordering/invariant-safe`
- Branch trước: `feat/webhook-ordering/baseline`
- Branch sau: `feat/webhook-ordering/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/webhook-ordering/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/webhook-ordering/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/webhook-ordering`
- Docs: `docs/intermediate/webhook-ordering/README.md`
- Implementation: `docs/intermediate/webhook-ordering/implementation-guide.md`
- Database: `docs/intermediate/webhook-ordering/database.md`
- Deployment: `docs/intermediate/webhook-ordering/deployment-guide.md`
- Review: `docs/intermediate/webhook-ordering/review-checklist.md`
