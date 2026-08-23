# Changelog — Typing Indicator

## Final
- Hoàn thiện executable lab, UI, config, test và database decision.

## Invariant-safe
- Bổ sung `debounce + ephemeral TTL event` để bảo vệ `Typing state là ephemeral, có debounce và expiry`.

## Baseline
- Mô phỏng implementation trực tiếp để quan sát failure pressure.
