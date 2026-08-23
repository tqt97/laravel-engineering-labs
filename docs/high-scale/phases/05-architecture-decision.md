# Phase 5 — architecture-decision

## Requirement / Pressure

Final architecture là tập trade-off chứ không phải template microservice.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/high-scale/failure-isolation..feat/high-scale/architecture-decision
```
