# Changelog — Order Split Fulfillment

## Final
- Hoàn thiện executable lab, UI, config, test và database decision.

## Invariant-safe
- Bổ sung `allocation ledger + idempotent fulfillment state` để bảo vệ `Tổng quantity fulfillment phải bằng quantity order line và không double ship`.

## Baseline
- Mô phỏng implementation trực tiếp để quan sát failure pressure.
