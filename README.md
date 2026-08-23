# Bulk Action có Partial Result

> **Curriculum:** `bulk-action` · **Phase:** `Partial result` · **Branch:** `feat/bulk-action/partial-result`

README này chỉ mô tả bài toán **Bulk Action có Partial Result**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Chọn 10.000 record rồi xử lý trong một HTTP request gây timeout và khó retry.

## Invariant

> Mỗi item có status độc lập; retry batch không được lặp side effect của item đã thành công.

## Pattern/mechanism

**Command, Chunking, Queue, Result Aggregation**

## Điều hướng

- Phase trước: `feat/bulk-action/chunked-jobs`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/bulk-action/README.md`](docs/bulk-action/README.md).
- Changelog: [`docs/bulk-action/CHANGELOG.md`](docs/bulk-action/CHANGELOG.md).
- Database: [`docs/bulk-action/database.md`](docs/bulk-action/database.md)

## Diff

```bash
git diff feat/bulk-action/chunked-jobs..feat/bulk-action/partial-result -- app tests database
```

## Test

```bash
php artisan test --filter=BulkAction
```

## Ví dụ domain ở final phase

- `BulkResult`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/BulkAction/BulkResultTest.php`.
