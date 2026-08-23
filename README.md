# Recent activity / timeline ổn định

> Curriculum trung cấp · `feat/activity-timeline/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Offset pagination bị skip/duplicate khi event mới chèn vào đầu feed.

## Invariant

**Cursor phải dùng ordering ổn định gồm timestamp + unique id.**

## Mục tiêu phase

Offset pagination bị skip/duplicate khi event mới chèn vào đầu feed.

## Kiến thức chính

Cursor pagination, stable ordering.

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

Mở `http://localhost:8000/labs/intermediate/activity-timeline`.

## Theo dõi evolution

- Branch hiện tại: `feat/activity-timeline/invariant-safe`
- Branch trước: `feat/activity-timeline/baseline`
- Branch sau: `feat/activity-timeline/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/activity-timeline/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/activity-timeline/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/activity-timeline`
- Docs: `docs/intermediate/activity-timeline/README.md`
- Implementation: `docs/intermediate/activity-timeline/implementation-guide.md`
- Database: `docs/intermediate/activity-timeline/database.md`
- Deployment: `docs/intermediate/activity-timeline/deployment-guide.md`
- Review: `docs/intermediate/activity-timeline/review-checklist.md`
