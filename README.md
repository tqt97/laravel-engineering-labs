# Role/permission inheritance

> Curriculum trung cấp · `feat/permission-inheritance/invariant-safe` · Phase **Invariant-safe**

## Bài toán

Permission user/team/project chồng nhau và khó giải thích quyết định.

## Invariant

**Explicit deny ưu tiên; quyết định cuối phải truy ra nguồn rule.**

## Mục tiêu phase

Permission user/team/project chồng nhau và khó giải thích quyết định.

## Kiến thức chính

Policy composition, deny precedence.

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

Mở `http://localhost:8000/labs/intermediate/permission-inheritance`.

## Theo dõi evolution

- Branch hiện tại: `feat/permission-inheritance/invariant-safe`
- Branch trước: `feat/permission-inheritance/baseline`
- Branch sau: `feat/permission-inheritance/final`

Đọc tài liệu đầy đủ tại `docs/intermediate/permission-inheritance/README.md` trên final branch.

## Nguyên tắc triển khai

- Không đưa invariant vào JavaScript.
- Nếu cần persistence, database constraint là lớp bảo vệ cuối.
- Queue/retry phải giả định at-least-once.
- Mọi failure quan trọng phải trả evidence có thể quan sát trên UI.


## Chạy branch hiện tại

```bash
git checkout feat/permission-inheritance/invariant-safe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/permission-inheritance`
- Docs: `docs/intermediate/permission-inheritance/README.md`
- Implementation: `docs/intermediate/permission-inheritance/implementation-guide.md`
- Database: `docs/intermediate/permission-inheritance/database.md`
- Deployment: `docs/intermediate/permission-inheritance/deployment-guide.md`
- Review: `docs/intermediate/permission-inheritance/review-checklist.md`
