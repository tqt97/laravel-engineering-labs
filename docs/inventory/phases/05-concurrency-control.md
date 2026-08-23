# Phase 5 — concurrency-control

## Requirement / Pressure

Atomic update/version/constraint bảo vệ oversell.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/inventory/reservation..feat/inventory/concurrency-control
```
