# Soft Delete, Restore & Retention

> **Curriculum:** `soft-delete-lifecycle` · **Phase:** `Delete baseline` · **Branch:** `feat/soft-delete-lifecycle/delete-baseline`

README này chỉ mô tả bài toán **Soft Delete, Restore & Retention**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Soft delete tưởng đơn giản nhưng restore có thể đụng unique key và retention phải có lifecycle rõ.

## Invariant

> Record active không được trùng business key; restore chỉ hợp lệ khi invariant active vẫn đúng.

## Pattern/mechanism

**State, Policy, Database Constraint**

## Điều hướng

- Đây là baseline.
- Phase tiếp theo: `feat/soft-delete-lifecycle/soft-delete-state`.

## Tài liệu

- Full feature guide: [`docs/soft-delete-lifecycle/README.md`](docs/soft-delete-lifecycle/README.md).
- Changelog: [`docs/soft-delete-lifecycle/CHANGELOG.md`](docs/soft-delete-lifecycle/CHANGELOG.md).

## Diff

```bash
git diff feat/soft-delete-lifecycle/delete-baseline..feat/soft-delete-lifecycle/soft-delete-state -- app tests database
```

## Test

```bash
php artisan test --filter=SoftDeleteLifecycle
```
