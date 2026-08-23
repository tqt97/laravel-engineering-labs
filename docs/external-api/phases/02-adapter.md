# Phase 2 — adapter

## Requirement / Pressure

Adapter chống rò schema/provider vào application.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/external-api/baseline..feat/external-api/adapter
```
