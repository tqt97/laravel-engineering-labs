# Phase 1 — baseline

## Requirement / Pressure

Order service gọi mail/inventory/analytics trực tiếp gây coupling.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff main..feat/order-events/baseline
```
