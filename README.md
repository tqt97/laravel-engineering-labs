# Giữ chỗ tồn kho có thời hạn

> Curriculum trung cấp · `feat/stock-reservation/invariant-safe` · Phase **Invariant-safe**

## Bài toán

User giữ hàng rồi bỏ checkout làm stock bị khóa vô thời hạn.

## Invariant

**Tổng reserved không vượt stock và reservation hết TTL phải trả hàng.**

## Mục tiêu phase

User giữ hàng rồi bỏ checkout làm stock bị khóa vô thời hạn.

## Kiến thức chính

Reservation, TTL, state, scheduler.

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

Mở `http://localhost:8000/labs/intermediate/stock-reservation`.

## Theo dõi evolution

- Branch hiện tại: `feat/stock-reservation/invariant-safe`
- Branch trước: `feat/stock-reservation/baseline`
- Branch sau: `feat/stock-reservation/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/stock-reservation/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/stock-reservation/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/stock-reservation`
- Docs: `docs/intermediate/stock-reservation/README.md`
- Implementation: `docs/intermediate/stock-reservation/implementation-guide.md`
- Database: `docs/intermediate/stock-reservation/database.md`
- Deployment: `docs/intermediate/stock-reservation/deployment-guide.md`
- Review: `docs/intermediate/stock-reservation/review-checklist.md`
