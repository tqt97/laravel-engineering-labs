# Phase 3 — state-machine

## Requirement / Pressure

Không cho approve/reject từ state không hợp lệ.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/approval/approval-chain..feat/approval/state-machine
```
