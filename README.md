# Coupon usage limit dưới concurrency

> Curriculum trung cấp · `feat/coupon-concurrency/baseline` · Phase **Baseline**

## Bài toán

Còn một lượt coupon nhưng nhiều checkout cùng dùng.

## Invariant

**Số redemption thành công không vượt usage_limit và mỗi order chỉ redeem một lần.**

## Mục tiêu phase

Còn một lượt coupon nhưng nhiều checkout cùng dùng.

## Kiến thức chính

Atomic counter, unique redemption.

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

Mở `http://localhost:8000/labs/intermediate/coupon-concurrency`.

## Theo dõi evolution

- Branch hiện tại: `feat/coupon-concurrency/baseline`
- Branch trước: `main shared portal base`
- Branch sau: `feat/coupon-concurrency/invariant-safe`

Đọc tài liệu đầy đủ tại `docs/intermediate/coupon-concurrency/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.
