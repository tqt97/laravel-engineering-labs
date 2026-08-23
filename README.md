# Upload file lớn resumable

> Curriculum trung cấp · `feat/resumable-upload/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Network rớt giữa upload làm user phải gửi lại toàn bộ file.

## Invariant

**Chunk chỉ được commit một lần, checksum phải đúng và finalize chỉ khi đủ chunk.**

## Mục tiêu phase

Network rớt giữa upload làm user phải gửi lại toàn bộ file.

## Kiến thức chính

Chunking, checksum, resume, cleanup.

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

Mở `http://localhost:8000/labs/intermediate/resumable-upload`.

## Theo dõi evolution

- Branch hiện tại: `feat/resumable-upload/invariant-safe`
- Branch trước: `feat/resumable-upload/baseline`
- Branch sau: `feat/resumable-upload/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/resumable-upload/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/resumable-upload/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/resumable-upload`
- Docs: `docs/intermediate/resumable-upload/README.md`
- Implementation: `docs/intermediate/resumable-upload/implementation-guide.md`
- Database: `docs/intermediate/resumable-upload/database.md`
- Deployment: `docs/intermediate/resumable-upload/deployment-guide.md`
- Review: `docs/intermediate/resumable-upload/review-checklist.md`
