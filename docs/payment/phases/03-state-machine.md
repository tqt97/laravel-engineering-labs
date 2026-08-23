# Phase 3 — state-machine

## Requirement / Pressure

Payment có lifecycle và invariant; State Machine ngăn transition sai.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/payment/gateway-strategy..feat/payment/state-machine
```
