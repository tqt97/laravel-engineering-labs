# Autosave Form Draft & Optimistic Concurrency

> **Curriculum:** `form-draft` · **Phase:** `Conflict policy` · **Branch:** `feat/form-draft/conflict-policy`

README này chỉ mô tả bài toán **Autosave Form Draft & Optimistic Concurrency**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Hai tab autosave cùng form có thể ghi đè dữ liệu mới bằng payload cũ.

## Invariant

> Update chỉ thành công khi version client dựa trên vẫn là version hiện tại.

## Pattern/mechanism

**Optimistic Lock, Version, Merge Policy**

## Điều hướng

- Phase trước: `feat/form-draft/optimistic-lock`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/form-draft/README.md`](docs/form-draft/README.md).
- Changelog: [`docs/form-draft/CHANGELOG.md`](docs/form-draft/CHANGELOG.md).
- Database: [`docs/form-draft/database.md`](docs/form-draft/database.md)

## Diff

```bash
git diff feat/form-draft/optimistic-lock..feat/form-draft/conflict-policy -- app tests database
```

## Test

```bash
php artisan test --filter=FormDraft
```

## Ví dụ domain ở final phase

- `DraftVersion`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/FormDraft/DraftVersionTest.php`.
