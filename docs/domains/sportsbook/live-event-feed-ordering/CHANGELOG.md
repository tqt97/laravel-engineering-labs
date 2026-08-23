# Changelog — Live Event Feed Ordering

## Final
- Hoàn thiện executable lab, UI, config, test và database decision.

## Invariant-safe
- Bổ sung `ordered event projection + gap recovery` để bảo vệ `Projection chỉ tiến theo event version và phát hiện gap`.

## Baseline
- Mô phỏng implementation trực tiếp để quan sát failure pressure.
