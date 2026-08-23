# Search indexing async

> Curriculum trung cấp · `feat/async-search-index/invariant-safe` · Phase **Invariant-safe**

## Bài toán

DB commit xong nhưng search index chưa cập nhật.

## Invariant

**Mọi version đã commit phải cuối cùng được index và event duplicate không làm rollback version.**

## Mục tiêu phase

DB commit xong nhưng search index chưa cập nhật.

## Kiến thức chính

Outbox, eventual consistency, reindex.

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

Mở `http://localhost:8000/labs/intermediate/async-search-index`.

## Theo dõi evolution

- Branch hiện tại: `feat/async-search-index/invariant-safe`
- Branch trước: `feat/async-search-index/baseline`
- Branch sau: `feat/async-search-index/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/async-search-index/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/async-search-index/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/async-search-index`
- Docs: `docs/intermediate/async-search-index/README.md`
- Implementation: `docs/intermediate/async-search-index/implementation-guide.md`
- Database: `docs/intermediate/async-search-index/database.md`
- Deployment: `docs/intermediate/async-search-index/deployment-guide.md`
- Review: `docs/intermediate/async-search-index/review-checklist.md`
