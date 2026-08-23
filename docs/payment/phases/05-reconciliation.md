# Phase 5 — reconciliation

## Requirement / Pressure

Provider và local state có thể lệch; reconciliation phát hiện và sửa sai lệch.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/payment/idempotent-webhook..feat/payment/reconciliation
```
