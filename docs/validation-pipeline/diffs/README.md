# Patch artifacts — Data Validation nhiều bước

Các file `.diff` được generate trực tiếp bằng `git diff` giữa hai branch liên tiếp.

- `01-validator-baseline-to-specifications.diff`: `feat/validation-pipeline/validator-baseline` → `feat/validation-pipeline/specifications`
- `02-specifications-to-validation-chain.diff`: `feat/validation-pipeline/specifications` → `feat/validation-pipeline/validation-chain`
- `03-validation-chain-to-error-aggregation.diff`: `feat/validation-pipeline/validation-chain` → `feat/validation-pipeline/error-aggregation`
