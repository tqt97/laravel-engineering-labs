# Patch artifacts — Shopping Cart Checkout

Các file `.diff` được generate trực tiếp bằng `git diff` giữa hai branch liên tiếp.

- `01-controller-baseline-to-application-service.diff`: `feat/checkout/controller-baseline` → `feat/checkout/application-service`
- `02-application-service-to-provider-strategies.diff`: `feat/checkout/application-service` → `feat/checkout/provider-strategies`
- `03-provider-strategies-to-transaction-boundary.diff`: `feat/checkout/provider-strategies` → `feat/checkout/transaction-boundary`
