# Phase 2 — state-machine

## Requirement / Pressure

State transition trở thành business invariant có thể test.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/order-workflow/baseline..feat/order-workflow/state-machine
```
