# Multi-tenant Data Isolation

> **Curriculum:** `multi-tenant` · **Phase:** `Composite constraint` · **Branch:** `feat/multi-tenant/composite-constraint`

README này chỉ mô tả bài toán **Multi-tenant Data Isolation**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Thiếu tenant_id ở một query có thể lộ dữ liệu tenant khác.

## Invariant

> Mọi business row thuộc đúng một tenant và business unique key phải scoped theo tenant.

## Pattern/mechanism

**Scope, Policy, Composite Constraint**

## Điều hướng

- Phase trước: `feat/multi-tenant/tenant-scope`.
- Phase tiếp theo: `feat/multi-tenant/boundary-test`.

## Tài liệu

- Full feature guide: [`docs/multi-tenant/README.md`](docs/multi-tenant/README.md).
- Changelog: [`docs/multi-tenant/CHANGELOG.md`](docs/multi-tenant/CHANGELOG.md).

## Diff

```bash
git diff feat/multi-tenant/tenant-scope..feat/multi-tenant/composite-constraint -- app tests database
```

## Test

```bash
php artisan test --filter=MultiTenant
```


## Chạy branch hiện tại

```bash
git checkout feat/multi-tenant/composite-constraint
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
