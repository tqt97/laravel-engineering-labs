# Patch artifacts — feature-flag

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-boolean-baseline-to-evaluation-strategy.diff`: `feat/feature-flag/boolean-baseline` → `feat/feature-flag/evaluation-strategy`
- `02-evaluation-strategy-to-target-specifications.diff`: `feat/feature-flag/evaluation-strategy` → `feat/feature-flag/target-specifications`
- `03-target-specifications-to-percentage-rollout.diff`: `feat/feature-flag/target-specifications` → `feat/feature-flag/percentage-rollout`
