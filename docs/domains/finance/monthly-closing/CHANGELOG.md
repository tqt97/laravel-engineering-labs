# Changelog — Monthly Accounting Close

## Final
- Hoàn thiện executable lab, UI, config, test và database decision.

## Invariant-safe
- Bổ sung `period lock + compensating journal` để bảo vệ `Không mutate kỳ đã close; correction đi kỳ mở bằng adjustment`.

## Baseline
- Mô phỏng implementation trực tiếp để quan sát failure pressure.
