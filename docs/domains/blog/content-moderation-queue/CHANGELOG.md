# Changelog — Content Moderation Queue

## Final
- Hoàn thiện executable lab, UI, config, test và database decision.

## Invariant-safe
- Bổ sung `claim lease + moderation state machine` để bảo vệ `Một item không bị hai moderator xử lý trái ngược`.

## Baseline
- Mô phỏng implementation trực tiếp để quan sát failure pressure.
