# Phase 2 — saga-steps

## Requirement / Pressure

Mỗi step có forward action và compensation.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/distributed-order/baseline..feat/distributed-order/saga-steps
```
