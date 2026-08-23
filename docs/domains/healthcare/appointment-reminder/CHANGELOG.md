# Changelog — Appointment Reminder

## Final
- Hoàn thiện executable lab, UI, config, test và database decision.

## Invariant-safe
- Bổ sung `dedupe key + notification schedule` để bảo vệ `Mỗi appointment/reminder window chỉ gửi một notification canonical`.

## Baseline
- Mô phỏng implementation trực tiếp để quan sát failure pressure.
