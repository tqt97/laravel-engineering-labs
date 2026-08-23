# Cache invalidation theo dependency

> Curriculum trung cấp · `feat/cache-invalidation/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Product update nhưng listing cache vẫn stale.

## Invariant

**Cache key/version của dependent view phải thay khi dependency thay đổi.**

## Mục tiêu phase

Product update nhưng listing cache vẫn stale.

## Kiến thức chính

Version keys, tags, dependency.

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

Mở `http://localhost:8000/labs/intermediate/cache-invalidation`.

## Theo dõi evolution

- Branch hiện tại: `feat/cache-invalidation/invariant-safe`
- Branch trước: `feat/cache-invalidation/baseline`
- Branch sau: `feat/cache-invalidation/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/cache-invalidation/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/cache-invalidation/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/cache-invalidation`
- Docs: `docs/intermediate/cache-invalidation/README.md`
- Implementation: `docs/intermediate/cache-invalidation/implementation-guide.md`
- Database: `docs/intermediate/cache-invalidation/database.md`
- Deployment: `docs/intermediate/cache-invalidation/deployment-guide.md`
- Review: `docs/intermediate/cache-invalidation/review-checklist.md`
