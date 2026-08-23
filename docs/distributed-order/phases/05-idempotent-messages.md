# Phase 5 — idempotent-messages

## Requirement / Pressure

Message duplicate/out-of-order không được tạo side effect lặp.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/distributed-order/process-manager..feat/distributed-order/idempotent-messages
```
