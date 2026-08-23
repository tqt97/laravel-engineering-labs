# Phase 5 — contention-observability

## Requirement / Pressure

Production cần biết lock wait, conflict và retry thay vì chỉ thấy 409.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/booking/optimistic-constraint..feat/booking/contention-observability
```
