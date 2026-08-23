# Read replica lag

> Curriculum trung cấp · `feat/read-replica-lag/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Vừa ghi primary xong đọc replica chưa thấy dữ liệu.

## Invariant

**Read-your-write phải được đảm bảo trong consistency window khi flow yêu cầu.**

## Mục tiêu phase

Vừa ghi primary xong đọc replica chưa thấy dữ liệu.

## Kiến thức chính

Sticky read, LSN/version token.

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

Mở `http://localhost:8000/labs/intermediate/read-replica-lag`.

## Theo dõi evolution

- Branch hiện tại: `feat/read-replica-lag/invariant-safe`
- Branch trước: `feat/read-replica-lag/baseline`
- Branch sau: `feat/read-replica-lag/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/read-replica-lag/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/read-replica-lag/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/read-replica-lag`
- Docs: `docs/intermediate/read-replica-lag/README.md`
- Implementation: `docs/intermediate/read-replica-lag/implementation-guide.md`
- Database: `docs/intermediate/read-replica-lag/database.md`
- Deployment: `docs/intermediate/read-replica-lag/deployment-guide.md`
- Review: `docs/intermediate/read-replica-lag/review-checklist.md`
