# Phase 3 — cache-aside

## Requirement / Pressure

Cache hit/miss/invalidation phải explicit.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/cache/decorator..feat/cache/cache-aside
```
