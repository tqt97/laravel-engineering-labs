# Phase 4 — reservation

## Requirement / Pressure

Reservation giảm thời gian giữ transaction và model pending stock.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/inventory/specification..feat/inventory/reservation
```
