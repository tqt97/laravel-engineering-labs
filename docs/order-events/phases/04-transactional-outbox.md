# Phase 4 — transactional-outbox

## Requirement / Pressure

Outbox đóng atomicity gap DB commit vs publish.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/order-events/queued-listeners..feat/order-events/transactional-outbox
```
