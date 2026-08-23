# Import có preview trước commit

> Curriculum trung cấp · `feat/import-preview/invariant-safe` · Phase **Invariant-safe**

## Bài toán

File import sai nhưng dữ liệu đã ghi nửa chừng.

## Invariant

**Preview không tạo side effect; commit chỉ chạy khi toàn bộ row đạt policy.**

## Mục tiêu phase

File import sai nhưng dữ liệu đã ghi nửa chừng.

## Kiến thức chính

Staging, validation pipeline, transaction.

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

Mở `http://localhost:8000/labs/intermediate/import-preview`.

## Theo dõi evolution

- Branch hiện tại: `feat/import-preview/invariant-safe`
- Branch trước: `feat/import-preview/baseline`
- Branch sau: `feat/import-preview/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/import-preview/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/import-preview/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/import-preview`
- Docs: `docs/intermediate/import-preview/README.md`
- Implementation: `docs/intermediate/import-preview/implementation-guide.md`
- Database: `docs/intermediate/import-preview/database.md`
- Deployment: `docs/intermediate/import-preview/deployment-guide.md`
- Review: `docs/intermediate/import-preview/review-checklist.md`
