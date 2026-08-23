# Patch artifacts — api-retry

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-direct-client-to-client-decorator.diff`: `feat/api-retry/direct-client` → `feat/api-retry/client-decorator`
- `02-client-decorator-to-retry-backoff.diff`: `feat/api-retry/client-decorator` → `feat/api-retry/retry-backoff`
- `03-retry-backoff-to-circuit-breaker.diff`: `feat/api-retry/retry-backoff` → `feat/api-retry/circuit-breaker`
