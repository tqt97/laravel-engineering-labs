# Cancel long-running job

> Curriculum trung cấp · `feat/job-cancellation/baseline` · Phase **Baseline**

## Bài toán

User muốn dừng job nhưng worker đang xử lý hàng nghìn item.

## Invariant

**Cancellation chỉ có hiệu lực tại safe checkpoint và không rollback phần đã commit.**

## Mục tiêu phase

User muốn dừng job nhưng worker đang xử lý hàng nghìn item.

## Kiến thức chính

Cooperative cancellation, checkpoint.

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

Mở `http://localhost:8000/labs/intermediate/job-cancellation`.

## Theo dõi evolution

- Branch hiện tại: `feat/job-cancellation/baseline`
- Branch trước: `main shared portal base`
- Branch sau: `feat/job-cancellation/invariant-safe`

Đọc tài liệu đầy đủ tại `docs/intermediate/job-cancellation/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/job-cancellation/baseline
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/job-cancellation`
- Docs: `docs/intermediate/job-cancellation/README.md`
- Implementation: `docs/intermediate/job-cancellation/implementation-guide.md`
- Database: `docs/intermediate/job-cancellation/database.md`
- Deployment: `docs/intermediate/job-cancellation/deployment-guide.md`
- Review: `docs/intermediate/job-cancellation/review-checklist.md`
