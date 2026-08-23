# Multi-tenant Data Isolation

> **Curriculum:** `multi-tenant` · **Phase:** `Boundary test` · **Branch:** `feat/multi-tenant/boundary-test`

README này chỉ mô tả bài toán **Multi-tenant Data Isolation**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Thiếu tenant_id ở một query có thể lộ dữ liệu tenant khác.

## Invariant

> Mọi business row thuộc đúng một tenant và business unique key phải scoped theo tenant.

## Pattern/mechanism

**Scope, Policy, Composite Constraint**

## Điều hướng

- Phase trước: `feat/multi-tenant/composite-constraint`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/multi-tenant/README.md`](docs/multi-tenant/README.md).
- Changelog: [`docs/multi-tenant/CHANGELOG.md`](docs/multi-tenant/CHANGELOG.md).
- Database: [`docs/multi-tenant/database.md`](docs/multi-tenant/database.md)

## Diff

```bash
git diff feat/multi-tenant/composite-constraint..feat/multi-tenant/boundary-test -- app tests database
```

## Test

```bash
php artisan test --filter=MultiTenant
```

## Ví dụ domain ở final phase

- `TenantBoundary`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/MultiTenant/TenantBoundaryTest.php`.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/multi-tenant`.

- Controller: `app/Http/Controllers/Labs/MultiTenantDemoController.php`
- View: `resources/views/multi-tenant/index.blade.php`
- CSS: `resources/css/features/multi-tenant.css`
- JavaScript: `resources/js/features/multi-tenant.js`
- Config: `config/multi-tenant.php`
- ENV prefix: `LAB_MULTI_TENANT_*`
- Database: `docs/multi-tenant/database.md`
- Hướng dẫn triển khai: `docs/multi-tenant/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/multi-tenant/boundary-test
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/multi-tenant`
- Docs: `docs/multi-tenant/README.md`
- Implementation: `docs/multi-tenant/implementation-guide.md`
- Database: `docs/multi-tenant/database.md`
- Deployment: `docs/multi-tenant/deployment-guide.md`
- Review: `docs/multi-tenant/review-checklist.md`
