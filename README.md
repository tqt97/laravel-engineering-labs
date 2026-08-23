# Sinh Slug duy nhất dưới concurrency

> **Curriculum:** `unique-slug` · **Phase:** `Unique constraint` · **Branch:** `feat/unique-slug/unique-constraint`

README này chỉ mô tả bài toán **Sinh Slug duy nhất dưới concurrency**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Check slug tồn tại rồi insert vẫn race khi hai request chạy cùng lúc.

## Invariant

> Slug active phải unique bằng database constraint; retry chỉ xử lý conflict đã được DB xác nhận.

## Pattern/mechanism

**Database Constraint, Retry, Deterministic Policy**

## Điều hướng

- Phase trước: `feat/unique-slug/exists-check-baseline`.
- Phase tiếp theo: `feat/unique-slug/conflict-retry`.

## Tài liệu

- Full feature guide: [`docs/unique-slug/README.md`](docs/unique-slug/README.md).
- Changelog: [`docs/unique-slug/CHANGELOG.md`](docs/unique-slug/CHANGELOG.md).

## Diff

```bash
git diff feat/unique-slug/exists-check-baseline..feat/unique-slug/unique-constraint -- app tests database
```

## Test

```bash
php artisan test --filter=UniqueSlug
```
