# Phase 2 — business-modules

## Requirement / Pressure

Order/Payment/Inventory trở thành unit ownership.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/modular-monolith/baseline..feat/modular-monolith/business-modules
```
