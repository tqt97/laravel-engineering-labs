# Phase 4 — domain-events

## Requirement / Pressure

Giảm direct module dependency.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/modular-monolith/ports-adapters..feat/modular-monolith/domain-events
```
