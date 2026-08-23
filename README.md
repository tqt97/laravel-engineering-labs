# Multi-tenant Data Isolation

> **Curriculum:** `multi-tenant` · **Phase:** `Manual filter` · **Branch:** `feat/multi-tenant/manual-filter`

README này chỉ mô tả bài toán **Multi-tenant Data Isolation**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Thiếu tenant_id ở một query có thể lộ dữ liệu tenant khác.

## Invariant

> Mọi business row thuộc đúng một tenant và business unique key phải scoped theo tenant.

## Pattern/mechanism

**Scope, Policy, Composite Constraint**

## Điều hướng

- Đây là baseline.
- Phase tiếp theo: `feat/multi-tenant/tenant-scope`.

## Tài liệu

- Full feature guide: [`docs/multi-tenant/README.md`](docs/multi-tenant/README.md).
- Changelog: [`docs/multi-tenant/CHANGELOG.md`](docs/multi-tenant/CHANGELOG.md).

## Diff

```bash
git diff feat/multi-tenant/manual-filter..feat/multi-tenant/tenant-scope -- app tests database
```

## Test

```bash
php artisan test --filter=MultiTenant
```
