# File Deduplication & Content Addressing

> **Curriculum:** `file-deduplication` · **Phase:** `Content-addressed storage` · **Branch:** `feat/file-deduplication/content-addressed-storage`

README này chỉ mô tả bài toán **File Deduplication & Content Addressing**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

User upload cùng file nhiều lần làm tốn storage và cleanup khó đúng.

## Invariant

> Một content hash đại diện một blob vật lý; xóa reference cuối mới được xóa blob.

## Pattern/mechanism

**Value Object, Repository, Reference Counting**

## Điều hướng

- Phase trước: `feat/file-deduplication/content-hash`.
- Phase tiếp theo: `feat/file-deduplication/reference-counting`.

## Tài liệu

- Full feature guide: [`docs/file-deduplication/README.md`](docs/file-deduplication/README.md).
- Changelog: [`docs/file-deduplication/CHANGELOG.md`](docs/file-deduplication/CHANGELOG.md).

## Diff

```bash
git diff feat/file-deduplication/content-hash..feat/file-deduplication/content-addressed-storage -- app tests database
```

## Test

```bash
php artisan test --filter=FileDeduplication
```


## Chạy branch hiện tại

```bash
git checkout feat/file-deduplication/content-addressed-storage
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
