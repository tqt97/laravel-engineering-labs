# Đặt lịch tránh trùng slot

> Curriculum trung cấp · `feat/appointment-conflict/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Hai người có thể đặt cùng một khung giờ nếu chỉ check rồi insert.

## Invariant

**Một resource không có hai appointment active chồng cùng slot.**

## Mục tiêu phase

Hai người có thể đặt cùng một khung giờ nếu chỉ check rồi insert.

## Kiến thức chính

Transaction, unique/exclusion constraint.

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

Mở `http://localhost:8000/labs/intermediate/appointment-conflict`.

## Theo dõi evolution

- Branch hiện tại: `feat/appointment-conflict/invariant-safe`
- Branch trước: `feat/appointment-conflict/baseline`
- Branch sau: `feat/appointment-conflict/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/appointment-conflict/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/appointment-conflict/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/appointment-conflict`
- Docs: `docs/intermediate/appointment-conflict/README.md`
- Implementation: `docs/intermediate/appointment-conflict/implementation-guide.md`
- Database: `docs/intermediate/appointment-conflict/database.md`
- Deployment: `docs/intermediate/appointment-conflict/deployment-guide.md`
- Review: `docs/intermediate/appointment-conflict/review-checklist.md`
