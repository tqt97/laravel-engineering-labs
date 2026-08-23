# Autosave Form Draft & Optimistic Concurrency

> **Curriculum:** `form-draft` · **Phase:** `Optimistic lock` · **Branch:** `feat/form-draft/optimistic-lock`

README này chỉ mô tả bài toán **Autosave Form Draft & Optimistic Concurrency**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Hai tab autosave cùng form có thể ghi đè dữ liệu mới bằng payload cũ.

## Invariant

> Update chỉ thành công khi version client dựa trên vẫn là version hiện tại.

## Pattern/mechanism

**Optimistic Lock, Version, Merge Policy**

## Điều hướng

- Phase trước: `feat/form-draft/version-column`.
- Phase tiếp theo: `feat/form-draft/conflict-policy`.

## Tài liệu

- Full feature guide: [`docs/form-draft/README.md`](docs/form-draft/README.md).
- Changelog: [`docs/form-draft/CHANGELOG.md`](docs/form-draft/CHANGELOG.md).

## Diff

```bash
git diff feat/form-draft/version-column..feat/form-draft/optimistic-lock -- app tests database
```

## Test

```bash
php artisan test --filter=FormDraft
```
