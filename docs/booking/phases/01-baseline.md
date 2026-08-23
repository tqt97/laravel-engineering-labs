# Phase 1 — baseline

## Requirement / Pressure

Đọc available rồi ghi là đủ ở single request nhưng sai khi concurrency.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff main..feat/booking/baseline
```
