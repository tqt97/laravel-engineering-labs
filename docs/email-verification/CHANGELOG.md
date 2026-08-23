# Changelog — Email Verification Token Lifecycle

## Phase 1 — `feat/email-verification/token-baseline`

- Requirement: Token baseline.
- Invariant: Token chỉ dùng một lần, có expiry, lưu hash và resend bị throttle.
- Code: `app/Labs/EmailVerification`.
- Test: `tests/Unit/Labs/EmailVerification`.

