# Phase 5 — rate-limit-observability

## Requirement / Pressure

429, latency, circuit state cần đo được.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/external-api/circuit-breaker..feat/external-api/rate-limit-observability
```
