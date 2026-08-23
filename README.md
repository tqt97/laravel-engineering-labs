# Timezone booking & DST

> Curriculum trung cấp · `feat/timezone-booking/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Lưu local time khiến cùng lịch hiển thị sai khi user ở timezone/DST khác.

## Invariant

**Persist UTC instant; timezone chỉ dùng để parse/display và validate DST boundary.**

## Mục tiêu phase

Lưu local time khiến cùng lịch hiển thị sai khi user ở timezone/DST khác.

## Kiến thức chính

UTC storage, local display, DST.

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

Mở `http://localhost:8000/labs/intermediate/timezone-booking`.

## Theo dõi evolution

- Branch hiện tại: `feat/timezone-booking/invariant-safe`
- Branch trước: `feat/timezone-booking/baseline`
- Branch sau: `feat/timezone-booking/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/timezone-booking/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/timezone-booking/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/timezone-booking`
- Docs: `docs/intermediate/timezone-booking/README.md`
- Implementation: `docs/intermediate/timezone-booking/implementation-guide.md`
- Database: `docs/intermediate/timezone-booking/database.md`
- Deployment: `docs/intermediate/timezone-booking/deployment-guide.md`
- Review: `docs/intermediate/timezone-booking/review-checklist.md`
