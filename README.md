# File Deduplication & Content Addressing

> **Curriculum:** `file-deduplication` · **Phase:** `Reference counting` · **Branch:** `feat/file-deduplication/reference-counting`

README này chỉ mô tả bài toán **File Deduplication & Content Addressing**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

User upload cùng file nhiều lần làm tốn storage và cleanup khó đúng.

## Invariant

> Một content hash đại diện một blob vật lý; xóa reference cuối mới được xóa blob.

## Pattern/mechanism

**Value Object, Repository, Reference Counting**

## Điều hướng

- Phase trước: `feat/file-deduplication/content-addressed-storage`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/file-deduplication/README.md`](docs/file-deduplication/README.md).
- Changelog: [`docs/file-deduplication/CHANGELOG.md`](docs/file-deduplication/CHANGELOG.md).
- Database: [`docs/file-deduplication/database.md`](docs/file-deduplication/database.md)

## Diff

```bash
git diff feat/file-deduplication/content-addressed-storage..feat/file-deduplication/reference-counting -- app tests database
```

## Test

```bash
php artisan test --filter=FileDeduplication
```

## Ví dụ domain ở final phase

- `BlobReferenceCounter`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/FileDeduplication/BlobReferenceCounterTest.php`.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/file-deduplication`.

- Controller: `app/Http/Controllers/Labs/FileDeduplicationDemoController.php`
- View: `resources/views/file-deduplication/index.blade.php`
- CSS: `resources/css/features/file-deduplication.css`
- JavaScript: `resources/js/features/file-deduplication.js`
- Config: `config/file-deduplication.php`
- ENV prefix: `LAB_FILE_DEDUPLICATION_*`
- Database: `docs/file-deduplication/database.md`
- Hướng dẫn triển khai: `docs/file-deduplication/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/file-deduplication/reference-counting
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/file-deduplication`
- Docs: `docs/file-deduplication/README.md`
- Implementation: `docs/file-deduplication/implementation-guide.md`
- Database: `docs/file-deduplication/database.md`
- Deployment: `docs/file-deduplication/deployment-guide.md`
- Review: `docs/file-deduplication/review-checklist.md`
