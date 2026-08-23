# Phase 3 — ports-adapters

## Requirement / Pressure

Module phụ thuộc contract thay vì internals.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/modular-monolith/business-modules..feat/modular-monolith/ports-adapters
```
