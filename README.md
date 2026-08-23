# Data Retention & Purge

> **Curriculum:** `data-retention` · **Phase:** `Legal hold` · **Branch:** `feat/data-retention/legal-hold`

README này chỉ mô tả bài toán **Data Retention & Purge**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Giữ dữ liệu mãi gây compliance/storage cost; hard delete ngay làm mất audit hoặc recovery window.

## Invariant

> Chỉ record vượt retention window và không có legal hold mới được purge.

## Pattern/mechanism

**Policy, State, Batch Job**

## Điều hướng

- Phase trước: `feat/data-retention/retention-policy`.
- Phase tiếp theo: `feat/data-retention/audited-purge`.

## Tài liệu

- Full feature guide: [`docs/data-retention/README.md`](docs/data-retention/README.md).
- Changelog: [`docs/data-retention/CHANGELOG.md`](docs/data-retention/CHANGELOG.md).

## Diff

```bash
git diff feat/data-retention/retention-policy..feat/data-retention/legal-hold -- app tests database
```

## Test

```bash
php artisan test --filter=DataRetention
```
