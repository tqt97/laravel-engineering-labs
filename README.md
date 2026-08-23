# Soft Delete, Restore & Retention

> **Curriculum:** `soft-delete-lifecycle` · **Phase:** `Retention purge` · **Branch:** `feat/soft-delete-lifecycle/retention-purge`

README này chỉ mô tả bài toán **Soft Delete, Restore & Retention**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Soft delete tưởng đơn giản nhưng restore có thể đụng unique key và retention phải có lifecycle rõ.

## Invariant

> Record active không được trùng business key; restore chỉ hợp lệ khi invariant active vẫn đúng.

## Pattern/mechanism

**State, Policy, Database Constraint**

## Điều hướng

- Phase trước: `feat/soft-delete-lifecycle/restore-conflict`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/soft-delete-lifecycle/README.md`](docs/soft-delete-lifecycle/README.md).
- Changelog: [`docs/soft-delete-lifecycle/CHANGELOG.md`](docs/soft-delete-lifecycle/CHANGELOG.md).
- Database: [`docs/soft-delete-lifecycle/database.md`](docs/soft-delete-lifecycle/database.md)

## Diff

```bash
git diff feat/soft-delete-lifecycle/restore-conflict..feat/soft-delete-lifecycle/retention-purge -- app tests database
```

## Test

```bash
php artisan test --filter=SoftDeleteLifecycle
```

## Ví dụ domain ở final phase

- `RestorePolicy`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/SoftDeleteLifecycle/RestorePolicyTest.php`.
