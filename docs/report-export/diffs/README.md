# Patch artifacts — report-export

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-csv-baseline-to-format-strategy.diff`: `feat/report-export/csv-baseline` → `feat/report-export/format-strategy`
- `02-format-strategy-to-exporter-factory.diff`: `feat/report-export/format-strategy` → `feat/report-export/exporter-factory`
- `03-exporter-factory-to-template-method.diff`: `feat/report-export/exporter-factory` → `feat/report-export/template-method`
