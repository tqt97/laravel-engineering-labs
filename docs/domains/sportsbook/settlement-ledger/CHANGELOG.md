# Changelog — Settlement Ledger

## Final
- Hoàn thiện executable lab, UI, config, test và database decision.

## Invariant-safe
- Bổ sung `append-only ledger + compensating entry` để bảo vệ `Mỗi settlement tạo ledger entry bù trừ; không sửa số dư trực tiếp`.

## Baseline
- Mô phỏng implementation trực tiếp để quan sát failure pressure.
