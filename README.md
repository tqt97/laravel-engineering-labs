# Payment reconciliation

> Curriculum trung cấp · `feat/payment-reconciliation/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Provider/bank statement và DB local có thể lệch trạng thái hoặc số tiền.

## Invariant

**Chỉ auto-match khi identity + amount + currency đạt policy; còn lại vào exception queue.**

## Mục tiêu phase

Provider/bank statement và DB local có thể lệch trạng thái hoặc số tiền.

## Kiến thức chính

Matching policy, exception queue.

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

Mở `http://localhost:8000/labs/intermediate/payment-reconciliation`.

## Theo dõi evolution

- Branch hiện tại: `feat/payment-reconciliation/invariant-safe`
- Branch trước: `feat/payment-reconciliation/baseline`
- Branch sau: `feat/payment-reconciliation/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/payment-reconciliation/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/payment-reconciliation/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/payment-reconciliation`
- Docs: `docs/intermediate/payment-reconciliation/README.md`
- Implementation: `docs/intermediate/payment-reconciliation/implementation-guide.md`
- Database: `docs/intermediate/payment-reconciliation/database.md`
- Deployment: `docs/intermediate/payment-reconciliation/deployment-guide.md`
- Review: `docs/intermediate/payment-reconciliation/review-checklist.md`
