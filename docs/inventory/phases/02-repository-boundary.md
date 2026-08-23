# Phase 2 — repository-boundary

## Requirement / Pressure

Repository chỉ xuất hiện khi persistence boundary thực sự cần thay thế/test.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/inventory/baseline..feat/inventory/repository-boundary
```
