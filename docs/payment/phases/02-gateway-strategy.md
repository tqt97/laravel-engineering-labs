# Phase 2 — gateway-strategy

## Requirement / Pressure

Nhiều gateway tạo behavior variation; Strategy cô lập từng provider.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/payment/vnpay-baseline..feat/payment/gateway-strategy
```
