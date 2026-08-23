# Phase 4 — circuit-breaker

## Requirement / Pressure

Provider lỗi kéo dài phải fail-fast thay vì khuếch đại.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/external-api/retry-backoff..feat/external-api/circuit-breaker
```
