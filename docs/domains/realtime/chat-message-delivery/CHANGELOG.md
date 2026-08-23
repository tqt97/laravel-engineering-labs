# Changelog — Chat Message Delivery

## Final
- Hoàn thiện executable lab, UI, config, test và database decision.

## Invariant-safe
- Bổ sung `client idempotency key + monotonic sequence` để bảo vệ `Client message id duy nhất và delivery có sequence`.

## Baseline
- Mô phỏng implementation trực tiếp để quan sát failure pressure.
