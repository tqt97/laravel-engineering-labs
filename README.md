# CSV export bảo vệ dữ liệu nhạy cảm

> Curriculum trung cấp · `feat/sensitive-export/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Role khác nhau không được thấy cùng tập cột dữ liệu.

## Invariant

**Projection/masking phải được quyết định server-side và audit được.**

## Mục tiêu phase

Role khác nhau không được thấy cùng tập cột dữ liệu.

## Kiến thức chính

Projection policy, masking, audit.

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

Mở `http://localhost:8000/labs/intermediate/sensitive-export`.

## Theo dõi evolution

- Branch hiện tại: `feat/sensitive-export/invariant-safe`
- Branch trước: `feat/sensitive-export/baseline`
- Branch sau: `feat/sensitive-export/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/sensitive-export/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/sensitive-export/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/sensitive-export`
- Docs: `docs/intermediate/sensitive-export/README.md`
- Implementation: `docs/intermediate/sensitive-export/implementation-guide.md`
- Database: `docs/intermediate/sensitive-export/database.md`
- Deployment: `docs/intermediate/sensitive-export/deployment-guide.md`
- Review: `docs/intermediate/sensitive-export/review-checklist.md`
