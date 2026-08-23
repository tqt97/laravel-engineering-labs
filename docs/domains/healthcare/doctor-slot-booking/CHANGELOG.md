# Changelog — Doctor Slot Booking

## Final
- Hoàn thiện executable lab, UI, config, test và database decision.

## Invariant-safe
- Bổ sung `unique/exclusion constraint + transaction` để bảo vệ `Một doctor/time slot chỉ có một booking active`.

## Baseline
- Mô phỏng implementation trực tiếp để quan sát failure pressure.
