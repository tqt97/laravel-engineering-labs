# Phase 4 — domain-events

## Requirement / Pressure

Observer giảm coupling với email/analytics/notification.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/order-workflow/commands..feat/order-workflow/domain-events
```
