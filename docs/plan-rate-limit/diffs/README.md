# Patch artifacts — plan-rate-limit

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-fixed-baseline-to-plan-policy.diff`: `feat/plan-rate-limit/fixed-baseline` → `feat/plan-rate-limit/plan-policy`
- `02-plan-policy-to-limiter-strategy.diff`: `feat/plan-rate-limit/plan-policy` → `feat/plan-rate-limit/limiter-strategy`
- `03-limiter-strategy-to-distributed-limit.diff`: `feat/plan-rate-limit/limiter-strategy` → `feat/plan-rate-limit/distributed-limit`
