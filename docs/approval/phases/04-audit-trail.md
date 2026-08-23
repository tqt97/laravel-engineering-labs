# Phase 4 — audit-trail

## Requirement / Pressure

Mọi quyết định cần evidence ai/lúc nào/lý do.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/approval/state-machine..feat/approval/audit-trail
```
