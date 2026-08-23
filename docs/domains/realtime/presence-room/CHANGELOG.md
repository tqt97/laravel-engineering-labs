# Changelog — Realtime Presence Room

## Final
- Hoàn thiện executable lab, UI, config, test và database decision.

## Invariant-safe
- Bổ sung `heartbeat + TTL presence set` để bảo vệ `Presence có TTL; disconnect mất event vẫn phải tự hết hạn`.

## Baseline
- Mô phỏng implementation trực tiếp để quan sát failure pressure.
