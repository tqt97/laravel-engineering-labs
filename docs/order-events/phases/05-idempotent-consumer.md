# Phase 5 — idempotent-consumer

## Requirement / Pressure

At-least-once yêu cầu consumer dedupe.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/order-events/transactional-outbox..feat/order-events/idempotent-consumer
```
