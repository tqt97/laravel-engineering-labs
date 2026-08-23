# Phase 4 — failure-isolation

## Requirement / Pressure

Một workload xấu không được kéo sập toàn hệ thống.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/high-scale/partitioning..feat/high-scale/failure-isolation
```
