# Changelog — Playback Progress

## Final
- Hoàn thiện executable lab, UI, config, test và database decision.

## Invariant-safe
- Bổ sung `monotonic timestamp/version merge` để bảo vệ `Progress không lùi do event cũ đến trễ`.

## Baseline
- Mô phỏng implementation trực tiếp để quan sát failure pressure.
