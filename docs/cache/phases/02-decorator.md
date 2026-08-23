# Phase 2 — decorator

## Requirement / Pressure

Decorator thêm cache mà không đổi consumer.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/cache/baseline..feat/cache/decorator
```
