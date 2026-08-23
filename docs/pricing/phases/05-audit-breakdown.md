# Phase 5 — audit-breakdown

## Requirement / Pressure

Kết quả cần giải thích rule nào đã áp dụng, không chỉ total.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/pricing/rule-chain..feat/pricing/audit-breakdown
```
