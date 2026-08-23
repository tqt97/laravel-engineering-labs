# Patch artifacts — shipping-fee

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-single-provider-to-provider-strategy.diff`: `feat/shipping-fee/single-provider` → `feat/shipping-fee/provider-strategy`
- `02-provider-strategy-to-provider-factory.diff`: `feat/shipping-fee/provider-strategy` → `feat/shipping-fee/provider-factory`
- `03-provider-factory-to-selection-policy.diff`: `feat/shipping-fee/provider-factory` → `feat/shipping-fee/selection-policy`
