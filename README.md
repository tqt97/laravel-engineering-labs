# Data Retention & Purge

> **Curriculum:** `data-retention` · **Phase:** `Audited purge` · **Branch:** `feat/data-retention/audited-purge`

README này chỉ mô tả bài toán **Data Retention & Purge**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Giữ dữ liệu mãi gây compliance/storage cost; hard delete ngay làm mất audit hoặc recovery window.

## Invariant

> Chỉ record vượt retention window và không có legal hold mới được purge.

## Pattern/mechanism

**Policy, State, Batch Job**

## Điều hướng

- Phase trước: `feat/data-retention/legal-hold`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/data-retention/README.md`](docs/data-retention/README.md).
- Changelog: [`docs/data-retention/CHANGELOG.md`](docs/data-retention/CHANGELOG.md).
- Database: [`docs/data-retention/database.md`](docs/data-retention/database.md)

## Diff

```bash
git diff feat/data-retention/legal-hold..feat/data-retention/audited-purge -- app tests database
```

## Test

```bash
php artisan test --filter=DataRetention
```

## Ví dụ domain ở final phase

- `RetentionPolicy`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/DataRetention/RetentionPolicyTest.php`.
