# Phase 5 — boundary-tests

## Requirement / Pressure

Architecture rule phải được test, không chỉ viết docs.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/modular-monolith/domain-events..feat/modular-monolith/boundary-tests
```
