# Changelog — Social Feed Fanout

## Final
- Hoàn thiện executable lab, UI, config, test và database decision.

## Invariant-safe
- Bổ sung `outbox + idempotent fanout consumer` để bảo vệ `Delivery at-least-once nhưng feed item không duplicate`.

## Baseline
- Mô phỏng implementation trực tiếp để quan sát failure pressure.
