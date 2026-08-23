# Patch artifacts — validation-pipeline

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-validator-baseline-to-specifications.diff`: `feat/validation-pipeline/validator-baseline` → `feat/validation-pipeline/specifications`
- `02-specifications-to-validation-chain.diff`: `feat/validation-pipeline/specifications` → `feat/validation-pipeline/validation-chain`
- `03-validation-chain-to-error-aggregation.diff`: `feat/validation-pipeline/validation-chain` → `feat/validation-pipeline/error-aggregation`
