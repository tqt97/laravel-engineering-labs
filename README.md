# Approval có delegation

> Curriculum trung cấp · `feat/approval-delegation/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Manager nghỉ phép làm request bị kẹt hoặc approve sai người.

## Invariant

**Delegation chỉ hợp lệ trong cửa sổ và mọi quyết định giữ audit principal + actor.**

## Mục tiêu phase

Manager nghỉ phép làm request bị kẹt hoặc approve sai người.

## Kiến thức chính

Chain, delegation window, audit.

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

Mở `http://localhost:8000/labs/intermediate/approval-delegation`.

## Theo dõi evolution

- Branch hiện tại: `feat/approval-delegation/invariant-safe`
- Branch trước: `feat/approval-delegation/baseline`
- Branch sau: `feat/approval-delegation/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/approval-delegation/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/approval-delegation/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/approval-delegation`
- Docs: `docs/intermediate/approval-delegation/README.md`
- Implementation: `docs/intermediate/approval-delegation/implementation-guide.md`
- Database: `docs/intermediate/approval-delegation/database.md`
- Deployment: `docs/intermediate/approval-delegation/deployment-guide.md`
- Review: `docs/intermediate/approval-delegation/review-checklist.md`
