# Phase 5 — orchestration

## Requirement / Pressure

Orchestrator làm rõ step, failure và compensation boundary.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/order-workflow/domain-events..feat/order-workflow/orchestration
```
