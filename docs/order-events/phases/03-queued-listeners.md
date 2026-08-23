# Phase 3 — queued-listeners

## Requirement / Pressure

Async giảm request latency nhưng thêm delivery semantics.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/order-events/domain-events..feat/order-events/queued-listeners
```
