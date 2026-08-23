# Patch artifacts — user-csv-import

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-csv-baseline-to-template-method.diff`: `feat/user-csv-import/csv-baseline` → `feat/user-csv-import/template-method`
- `02-template-method-to-parser-strategy.diff`: `feat/user-csv-import/template-method` → `feat/user-csv-import/parser-strategy`
- `03-parser-strategy-to-row-pipeline.diff`: `feat/user-csv-import/parser-strategy` → `feat/user-csv-import/row-pipeline`
