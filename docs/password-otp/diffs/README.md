# Patch artifacts — Password Reset / OTP

Các file `.diff` được generate trực tiếp bằng `git diff` giữa hai branch liên tiếp.

- `01-email-baseline-to-delivery-strategy.diff`: `feat/password-otp/email-baseline` → `feat/password-otp/delivery-strategy`
- `02-delivery-strategy-to-otp-state.diff`: `feat/password-otp/delivery-strategy` → `feat/password-otp/otp-state`
- `03-otp-state-to-attempt-rate-limit.diff`: `feat/password-otp/otp-state` → `feat/password-otp/attempt-rate-limit`
