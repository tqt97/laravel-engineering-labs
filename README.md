# Search autocomplete hiệu quả

> Curriculum trung cấp · `feat/autocomplete/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Mỗi keystroke gọi API gây tải lớn và response cũ có thể đè response mới.

## Invariant

**Chỉ query sau debounce/min length và chỉ render response của request mới nhất.**

## Mục tiêu phase

Mỗi keystroke gọi API gây tải lớn và response cũ có thể đè response mới.

## Kiến thức chính

Debounce, cache, prefix index.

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

Mở `http://localhost:8000/labs/intermediate/autocomplete`.

## Theo dõi evolution

- Branch hiện tại: `feat/autocomplete/invariant-safe`
- Branch trước: `feat/autocomplete/baseline`
- Branch sau: `feat/autocomplete/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/autocomplete/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/autocomplete/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/autocomplete`
- Docs: `docs/intermediate/autocomplete/README.md`
- Implementation: `docs/intermediate/autocomplete/implementation-guide.md`
- Database: `docs/intermediate/autocomplete/database.md`
- Deployment: `docs/intermediate/autocomplete/deployment-guide.md`
- Review: `docs/intermediate/autocomplete/review-checklist.md`
