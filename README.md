# Temporary private download URL

> Curriculum trung cấp · `feat/temporary-download/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Link private bị chia sẻ hoặc tồn tại quá lâu.

## Invariant

**Download cần authorization hợp lệ, signature đúng và chưa hết hạn.**

## Mục tiêu phase

Link private bị chia sẻ hoặc tồn tại quá lâu.

## Kiến thức chính

Signed URL, authorization, expiry.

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

Mở `http://localhost:8000/labs/intermediate/temporary-download`.

## Theo dõi evolution

- Branch hiện tại: `feat/temporary-download/invariant-safe`
- Branch trước: `feat/temporary-download/baseline`
- Branch sau: `feat/temporary-download/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/temporary-download/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/temporary-download/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/temporary-download`
- Docs: `docs/intermediate/temporary-download/README.md`
- Implementation: `docs/intermediate/temporary-download/implementation-guide.md`
- Database: `docs/intermediate/temporary-download/database.md`
- Deployment: `docs/intermediate/temporary-download/deployment-guide.md`
- Review: `docs/intermediate/temporary-download/review-checklist.md`
