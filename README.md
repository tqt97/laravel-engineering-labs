# Inventory transfer giữa kho

> Curriculum trung cấp · `feat/inventory-transfer/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Source giảm nhưng destination chưa tăng tạo mất stock logic.

## Invariant

**Transfer phải có ledger cân bằng; trạng thái incomplete cần retry/compensation.**

## Mục tiêu phase

Source giảm nhưng destination chưa tăng tạo mất stock logic.

## Kiến thức chính

State machine, ledger, compensation.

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

Mở `http://localhost:8000/labs/intermediate/inventory-transfer`.

## Theo dõi evolution

- Branch hiện tại: `feat/inventory-transfer/invariant-safe`
- Branch trước: `feat/inventory-transfer/baseline`
- Branch sau: `feat/inventory-transfer/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/inventory-transfer/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/inventory-transfer/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/inventory-transfer`
- Docs: `docs/intermediate/inventory-transfer/README.md`
- Implementation: `docs/intermediate/inventory-transfer/implementation-guide.md`
- Database: `docs/intermediate/inventory-transfer/database.md`
- Deployment: `docs/intermediate/inventory-transfer/deployment-guide.md`
- Review: `docs/intermediate/inventory-transfer/review-checklist.md`
