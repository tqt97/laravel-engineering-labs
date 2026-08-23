# Changelog — Usage Metering

## Final
- Hoàn thiện executable lab, UI, config, test và database decision.

## Invariant-safe
- Bổ sung `idempotent meter event + aggregate projection` để bảo vệ `Usage event có identity duy nhất và aggregation tái dựng được`.

## Baseline
- Mô phỏng implementation trực tiếp để quan sát failure pressure.
