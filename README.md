# Pagination ổn định cho dữ liệu lớn

> **Curriculum:** `pagination` · **Phase:** `Cursor pagination` · **Branch:** `feat/pagination/cursor-pagination`

README này chỉ mô tả bài toán **Pagination ổn định cho dữ liệu lớn**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

OFFSET lớn chậm và dữ liệu thay đổi làm duplicate/missing item giữa các page.

## Invariant

> Pagination phải có ordering deterministic; cursor không được dựa trên cột không ổn định.

## Pattern/mechanism

**Query Object, Cursor Pagination, Stable Ordering**

## Điều hướng

- Phase trước: `feat/pagination/offset-baseline`.
- Phase tiếp theo: `feat/pagination/stable-order`.

## Tài liệu

- Full feature guide: [`docs/pagination/README.md`](docs/pagination/README.md).
- Changelog: [`docs/pagination/CHANGELOG.md`](docs/pagination/CHANGELOG.md).

## Diff

```bash
git diff feat/pagination/offset-baseline..feat/pagination/cursor-pagination -- app tests database
```

## Test

```bash
php artisan test --filter=Pagination
```


## Chạy branch hiện tại

```bash
git checkout feat/pagination/cursor-pagination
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
