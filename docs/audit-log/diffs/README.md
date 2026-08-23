# Patch artifacts — audit-log

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-inline-baseline-to-domain-observer.diff`: `feat/audit-log/inline-baseline` → `feat/audit-log/domain-observer`
- `02-domain-observer-to-service-decorator.diff`: `feat/audit-log/domain-observer` → `feat/audit-log/service-decorator`
- `03-service-decorator-to-correlation-context.diff`: `feat/audit-log/service-decorator` → `feat/audit-log/correlation-context`
