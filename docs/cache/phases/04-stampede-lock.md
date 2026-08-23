# Phase 4 — stampede-lock

## Requirement / Pressure

Nhiều miss đồng thời không được dội xuống DB.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/cache/cache-aside..feat/cache/stampede-lock
```
