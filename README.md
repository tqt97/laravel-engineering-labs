# Pagination ổn định cho dữ liệu lớn

> **Curriculum:** `pagination` · **Phase:** `Index-aware query` · **Branch:** `feat/pagination/index-aware-query`

README này chỉ mô tả bài toán **Pagination ổn định cho dữ liệu lớn**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

OFFSET lớn chậm và dữ liệu thay đổi làm duplicate/missing item giữa các page.

## Invariant

> Pagination phải có ordering deterministic; cursor không được dựa trên cột không ổn định.

## Pattern/mechanism

**Query Object, Cursor Pagination, Stable Ordering**

## Điều hướng

- Phase trước: `feat/pagination/stable-order`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/pagination/README.md`](docs/pagination/README.md).
- Changelog: [`docs/pagination/CHANGELOG.md`](docs/pagination/CHANGELOG.md).
- Database: [`docs/pagination/database.md`](docs/pagination/database.md)

## Diff

```bash
git diff feat/pagination/stable-order..feat/pagination/index-aware-query -- app tests database
```

## Test

```bash
php artisan test --filter=Pagination
```

## Ví dụ domain ở final phase

- `StableCursor`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/Pagination/StableCursorTest.php`.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/pagination`.

- Controller: `app/Http/Controllers/Labs/PaginationDemoController.php`
- View: `resources/views/pagination/index.blade.php`
- CSS: `resources/css/features/pagination.css`
- JavaScript: `resources/js/features/pagination.js`
- Config: `config/pagination.php`
- ENV prefix: `LAB_PAGINATION_*`
- Database: `docs/pagination/database.md`
- Hướng dẫn triển khai: `docs/pagination/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/pagination/index-aware-query
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/pagination`
- Docs: `docs/pagination/README.md`
- Implementation: `docs/pagination/implementation-guide.md`
- Database: `docs/pagination/database.md`
- Deployment: `docs/pagination/deployment-guide.md`
- Review: `docs/pagination/review-checklist.md`
