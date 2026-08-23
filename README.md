# Job progress theo phần trăm

> Curriculum trung cấp · `feat/job-progress/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Import/export lâu khiến user không biết còn bao lâu.

## Invariant

**Progress phải đơn điệu, không vượt 100% và phản ánh checkpoint đã commit.**

## Mục tiêu phase

Import/export lâu khiến user không biết còn bao lâu.

## Kiến thức chính

Progress store, polling, checkpoints.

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

Mở `http://localhost:8000/labs/intermediate/job-progress`.

## Theo dõi evolution

- Branch hiện tại: `feat/job-progress/invariant-safe`
- Branch trước: `feat/job-progress/baseline`
- Branch sau: `feat/job-progress/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/job-progress/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/job-progress/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/job-progress`
- Docs: `docs/intermediate/job-progress/README.md`
- Implementation: `docs/intermediate/job-progress/implementation-guide.md`
- Database: `docs/intermediate/job-progress/database.md`
- Deployment: `docs/intermediate/job-progress/deployment-guide.md`
- Review: `docs/intermediate/job-progress/review-checklist.md`
