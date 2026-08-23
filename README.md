# Data Retention & Purge

> **Curriculum:** `data-retention` · **Phase:** `Retention policy` · **Branch:** `feat/data-retention/retention-policy`

README này chỉ mô tả bài toán **Data Retention & Purge**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Giữ dữ liệu mãi gây compliance/storage cost; hard delete ngay làm mất audit hoặc recovery window.

## Invariant

> Chỉ record vượt retention window và không có legal hold mới được purge.

## Pattern/mechanism

**Policy, State, Batch Job**

## Điều hướng

- Phase trước: `feat/data-retention/hard-delete-baseline`.
- Phase tiếp theo: `feat/data-retention/legal-hold`.

## Tài liệu

- Full feature guide: [`docs/data-retention/README.md`](docs/data-retention/README.md).
- Changelog: [`docs/data-retention/CHANGELOG.md`](docs/data-retention/CHANGELOG.md).

## Diff

```bash
git diff feat/data-retention/hard-delete-baseline..feat/data-retention/retention-policy -- app tests database
```

## Test

```bash
php artisan test --filter=DataRetention
```
