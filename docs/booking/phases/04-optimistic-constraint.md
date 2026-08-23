# Phase 4 — optimistic-constraint

## Requirement / Pressure

Version/constraint đưa correctness xuống DB thay vì chỉ application check.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/booking/pessimistic-lock..feat/booking/optimistic-constraint
```
