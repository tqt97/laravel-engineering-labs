# Diff guide — Email Verification Token Lifecycle

- `01-token-baseline-to-hashed-expiring-token.diff`: `feat/email-verification/token-baseline` → `feat/email-verification/hashed-expiring-token`.
- `02-hashed-expiring-token-to-resend-throttle.diff`: `feat/email-verification/hashed-expiring-token` → `feat/email-verification/resend-throttle`.
- `03-resend-throttle-to-single-consume.diff`: `feat/email-verification/resend-throttle` → `feat/email-verification/single-consume`.

## Cách tự xem

```bash
git diff feat/email-verification/token-baseline..feat/email-verification/hashed-expiring-token -- app tests database
```
