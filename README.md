# Bulk Action có Partial Result

> **Curriculum:** `bulk-action` · **Phase:** `Batch command` · **Branch:** `feat/bulk-action/batch-command`

README này chỉ mô tả bài toán **Bulk Action có Partial Result**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Chọn 10.000 record rồi xử lý trong một HTTP request gây timeout và khó retry.

## Invariant

> Mỗi item có status độc lập; retry batch không được lặp side effect của item đã thành công.

## Pattern/mechanism

**Command, Chunking, Queue, Result Aggregation**

## Điều hướng

- Phase trước: `feat/bulk-action/loop-baseline`.
- Phase tiếp theo: `feat/bulk-action/chunked-jobs`.

## Tài liệu

- Full feature guide: [`docs/bulk-action/README.md`](docs/bulk-action/README.md).
- Changelog: [`docs/bulk-action/CHANGELOG.md`](docs/bulk-action/CHANGELOG.md).

## Diff

```bash
git diff feat/bulk-action/loop-baseline..feat/bulk-action/batch-command -- app tests database
```

## Test

```bash
php artisan test --filter=BulkAction
```


## Chạy branch hiện tại

```bash
git checkout feat/bulk-action/batch-command
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/bulk-action`
- Docs: `docs/bulk-action/README.md`
- Implementation: `docs/bulk-action/implementation-guide.md`
- Database: `docs/bulk-action/database.md`
- Deployment: `docs/bulk-action/deployment-guide.md`
- Review: `docs/bulk-action/review-checklist.md`
