# Optimistic edit conflict

> Curriculum trung cấp · `feat/optimistic-edit/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Hai tab sửa cùng record làm last-write-wins ghi đè im lặng.

## Invariant

**Update chỉ thành công khi client_version bằng server_version.**

## Mục tiêu phase

Hai tab sửa cùng record làm last-write-wins ghi đè im lặng.

## Kiến thức chính

Version column, 409 conflict, merge policy.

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

Mở `http://localhost:8000/labs/intermediate/optimistic-edit`.

## Theo dõi evolution

- Branch hiện tại: `feat/optimistic-edit/invariant-safe`
- Branch trước: `feat/optimistic-edit/baseline`
- Branch sau: `feat/optimistic-edit/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/optimistic-edit/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/optimistic-edit/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/optimistic-edit`
- Docs: `docs/intermediate/optimistic-edit/README.md`
- Implementation: `docs/intermediate/optimistic-edit/implementation-guide.md`
- Database: `docs/intermediate/optimistic-edit/database.md`
- Deployment: `docs/intermediate/optimistic-edit/deployment-guide.md`
- Review: `docs/intermediate/optimistic-edit/review-checklist.md`
