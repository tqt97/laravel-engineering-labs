# Giỏ hàng hết hạn

> Curriculum trung cấp · `feat/cart-expiry/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Cart stale giữ giá và stock snapshot quá lâu.

## Invariant

**Cart hết TTL phải reprice/revalidate trước checkout.**

## Mục tiêu phase

Cart stale giữ giá và stock snapshot quá lâu.

## Kiến thức chính

Expiry policy, recalculation, snapshot.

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

Mở `http://localhost:8000/labs/intermediate/cart-expiry`.

## Theo dõi evolution

- Branch hiện tại: `feat/cart-expiry/invariant-safe`
- Branch trước: `feat/cart-expiry/baseline`
- Branch sau: `feat/cart-expiry/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/cart-expiry/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/cart-expiry/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/cart-expiry`
- Docs: `docs/intermediate/cart-expiry/README.md`
- Implementation: `docs/intermediate/cart-expiry/implementation-guide.md`
- Database: `docs/intermediate/cart-expiry/database.md`
- Deployment: `docs/intermediate/cart-expiry/deployment-guide.md`
- Review: `docs/intermediate/cart-expiry/review-checklist.md`
