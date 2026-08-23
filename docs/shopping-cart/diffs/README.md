# Patch artifacts — shopping-cart

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-cart-baseline-to-pricing-strategy.diff`: `feat/shopping-cart/cart-baseline` → `feat/shopping-cart/pricing-strategy`
- `02-pricing-strategy-to-cart-state.diff`: `feat/shopping-cart/pricing-strategy` → `feat/shopping-cart/cart-state`
- `03-cart-state-to-pricing-rules.diff`: `feat/shopping-cart/cart-state` → `feat/shopping-cart/pricing-rules`
