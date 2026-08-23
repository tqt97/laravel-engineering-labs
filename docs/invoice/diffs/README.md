# Patch artifacts — invoice

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-array-baseline-to-invoice-builder.diff`: `feat/invoice/array-baseline` → `feat/invoice/invoice-builder`
- `02-invoice-builder-to-calculation-strategy.diff`: `feat/invoice/invoice-builder` → `feat/invoice/calculation-strategy`
- `03-calculation-strategy-to-issued-snapshot.diff`: `feat/invoice/calculation-strategy` → `feat/invoice/issued-snapshot`
