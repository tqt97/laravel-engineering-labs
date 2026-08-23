# Patch artifacts — checkout

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-controller-baseline-to-application-service.diff`: `feat/checkout/controller-baseline` → `feat/checkout/application-service`
- `02-application-service-to-provider-strategies.diff`: `feat/checkout/application-service` → `feat/checkout/provider-strategies`
- `03-provider-strategies-to-transaction-boundary.diff`: `feat/checkout/provider-strategies` → `feat/checkout/transaction-boundary`
