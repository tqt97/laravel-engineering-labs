# Gửi email tránh duplicate

> Curriculum trung cấp · `feat/email-deduplication/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Queue retry sau timeout có thể gửi cùng email nhiều lần.

## Invariant

**Một delivery key chỉ tạo một side effect gửi mail logic.**

## Mục tiêu phase

Queue retry sau timeout có thể gửi cùng email nhiều lần.

## Kiến thức chính

Delivery key, idempotency, outbox.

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

Mở `http://localhost:8000/labs/intermediate/email-deduplication`.

## Theo dõi evolution

- Branch hiện tại: `feat/email-deduplication/invariant-safe`
- Branch trước: `feat/email-deduplication/baseline`
- Branch sau: `feat/email-deduplication/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/email-deduplication/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/email-deduplication/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/email-deduplication`
- Docs: `docs/intermediate/email-deduplication/README.md`
- Implementation: `docs/intermediate/email-deduplication/implementation-guide.md`
- Database: `docs/intermediate/email-deduplication/database.md`
- Deployment: `docs/intermediate/email-deduplication/deployment-guide.md`
- Review: `docs/intermediate/email-deduplication/review-checklist.md`
