# Phase 4 — idempotent-webhook

## Requirement / Pressure

Webhook có thể duplicate/out-of-order; idempotency bảo vệ side effect.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/payment/state-machine..feat/payment/idempotent-webhook
```
