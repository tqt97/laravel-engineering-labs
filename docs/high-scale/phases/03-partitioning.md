# Phase 3 — partitioning

## Requirement / Pressure

Partition khi một data/workload boundary thực sự vượt khả năng single node.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/high-scale/measurement..feat/high-scale/partitioning
```
