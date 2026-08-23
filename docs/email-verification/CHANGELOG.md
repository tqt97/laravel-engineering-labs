# Changelog — Email Verification Token Lifecycle

## Phase 1 — `feat/email-verification/token-baseline`

- Requirement: Token baseline.
- Invariant: Token chỉ dùng một lần, có expiry, lưu hash và resend bị throttle.
- Code: `app/Labs/EmailVerification`.
- Test: `tests/Unit/Labs/EmailVerification`.

## Phase 2 — `feat/email-verification/hashed-expiring-token`

- Requirement: Hashed expiring token.
- Invariant: Token chỉ dùng một lần, có expiry, lưu hash và resend bị throttle.
- Code: `app/Labs/EmailVerification`.
- Test: `tests/Unit/Labs/EmailVerification`.

## Phase 3 — `feat/email-verification/resend-throttle`

- Requirement: Resend throttle.
- Invariant: Token chỉ dùng một lần, có expiry, lưu hash và resend bị throttle.
- Code: `app/Labs/EmailVerification`.
- Test: `tests/Unit/Labs/EmailVerification`.

## Phase 4 — `feat/email-verification/single-consume`

- Requirement: Single consume.
- Invariant: Token chỉ dùng một lần, có expiry, lưu hash và resend bị throttle.
- Code: `app/Labs/EmailVerification`.
- Test: `tests/Unit/Labs/EmailVerification`.



## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
