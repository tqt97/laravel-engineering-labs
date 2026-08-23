# Phase 5 — stale-while-revalidate

## Requirement / Pressure

Trade latency/consistency được model rõ.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/cache/stampede-lock..feat/cache/stale-while-revalidate
```
