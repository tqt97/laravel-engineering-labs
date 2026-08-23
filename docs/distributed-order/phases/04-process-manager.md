# Phase 4 — process-manager

## Requirement / Pressure

Workflow dài cần durable state và correlation id.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/distributed-order/compensation..feat/distributed-order/process-manager
```
