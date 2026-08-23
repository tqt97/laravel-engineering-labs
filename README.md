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


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/bulk-action`.

- Controller: `app/Http/Controllers/Labs/BulkActionDemoController.php`
- View: `resources/views/bulk-action/index.blade.php`
- CSS: `resources/css/features/bulk-action.css`
- JavaScript: `resources/js/features/bulk-action.js`
- Config: `config/bulk-action.php`
- ENV prefix: `LAB_BULK_ACTION_*`
- Database: `docs/bulk-action/database.md`
- Hướng dẫn triển khai: `docs/bulk-action/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/bulk-action/partial-result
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
