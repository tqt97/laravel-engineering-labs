# Phase 2 — measurement

## Requirement / Pressure

p50/p95/p99 và saturation quyết định nơi tối ưu.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/high-scale/baseline..feat/high-scale/measurement
```
