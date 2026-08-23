# File Deduplication & Content Addressing

> **Curriculum:** `file-deduplication` · **Phase:** `Upload baseline` · **Branch:** `feat/file-deduplication/upload-baseline`

README này chỉ mô tả bài toán **File Deduplication & Content Addressing**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

User upload cùng file nhiều lần làm tốn storage và cleanup khó đúng.

## Invariant

> Một content hash đại diện một blob vật lý; xóa reference cuối mới được xóa blob.

## Pattern/mechanism

**Value Object, Repository, Reference Counting**

## Điều hướng

- Đây là baseline.
- Phase tiếp theo: `feat/file-deduplication/content-hash`.

## Tài liệu

- Full feature guide: [`docs/file-deduplication/README.md`](docs/file-deduplication/README.md).
- Changelog: [`docs/file-deduplication/CHANGELOG.md`](docs/file-deduplication/CHANGELOG.md).

## Diff

```bash
git diff feat/file-deduplication/upload-baseline..feat/file-deduplication/content-hash -- app tests database
```

## Test

```bash
php artisan test --filter=FileDeduplication
```
