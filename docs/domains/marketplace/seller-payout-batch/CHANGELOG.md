# Changelog — Seller Payout Batch

## Final
- Hoàn thiện executable lab, UI, config, test và database decision.

## Invariant-safe
- Bổ sung `claim batch + idempotent payout reconciliation` để bảo vệ `Một payable item chỉ thuộc tối đa một successful payout`.

## Baseline
- Mô phỏng implementation trực tiếp để quan sát failure pressure.
