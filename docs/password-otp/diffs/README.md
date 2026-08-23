# Patch artifacts — password-otp

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-email-baseline-to-delivery-strategy.diff`: `feat/password-otp/email-baseline` → `feat/password-otp/delivery-strategy`
- `02-delivery-strategy-to-otp-state.diff`: `feat/password-otp/delivery-strategy` → `feat/password-otp/otp-state`
- `03-otp-state-to-attempt-rate-limit.diff`: `feat/password-otp/otp-state` → `feat/password-otp/attempt-rate-limit`
