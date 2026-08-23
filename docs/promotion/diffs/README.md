# Patch artifacts — promotion

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-coupon-baseline-to-discount-strategy.diff`: `feat/promotion/coupon-baseline` → `feat/promotion/discount-strategy`
- `02-discount-strategy-to-eligibility-spec.diff`: `feat/promotion/discount-strategy` → `feat/promotion/eligibility-spec`
- `03-eligibility-spec-to-promotion-chain.diff`: `feat/promotion/eligibility-spec` → `feat/promotion/promotion-chain`
