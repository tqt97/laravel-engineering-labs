# Changelog — Tenant Invitation

## Final
- Hoàn thiện executable lab, UI, config, test và database decision.

## Invariant-safe
- Bổ sung `hashed token + scoped invitation state` để bảo vệ `Token single-use, có expiry và gắn tenant/email`.

## Baseline
- Mô phỏng implementation trực tiếp để quan sát failure pressure.
