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
