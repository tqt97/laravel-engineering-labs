# Phase 2 — domain-events

## Requirement / Pressure

Observer tách side effects khỏi use case chính.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/order-events/baseline..feat/order-events/domain-events
```
