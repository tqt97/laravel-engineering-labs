# Sinh Slug duy nhất dưới concurrency

> **Curriculum:** `unique-slug` · **Phase:** `Deterministic suffix` · **Branch:** `feat/unique-slug/deterministic-suffix`

README này chỉ mô tả bài toán **Sinh Slug duy nhất dưới concurrency**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Check slug tồn tại rồi insert vẫn race khi hai request chạy cùng lúc.

## Invariant

> Slug active phải unique bằng database constraint; retry chỉ xử lý conflict đã được DB xác nhận.

## Pattern/mechanism

**Database Constraint, Retry, Deterministic Policy**

## Điều hướng

- Phase trước: `feat/unique-slug/conflict-retry`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/unique-slug/README.md`](docs/unique-slug/README.md).
- Changelog: [`docs/unique-slug/CHANGELOG.md`](docs/unique-slug/CHANGELOG.md).
- Database: [`docs/unique-slug/database.md`](docs/unique-slug/database.md)

## Diff

```bash
git diff feat/unique-slug/conflict-retry..feat/unique-slug/deterministic-suffix -- app tests database
```

## Test

```bash
php artisan test --filter=UniqueSlug
```

## Ví dụ domain ở final phase

- `SlugCandidates`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/UniqueSlug/SlugCandidatesTest.php`.
