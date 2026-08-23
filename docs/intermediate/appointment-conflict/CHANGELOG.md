# Changelog — Đặt lịch tránh trùng slot

## Final
- Hoàn thiện executable lab, UI evidence, test, config/env và run guide.
- Ghi rõ invariant, storage decision và production trade-off.

## Invariant phase
- Thêm mechanism bảo vệ: Transaction, unique/exclusion constraint.
- Bổ sung database/runtime note cho failure chính.

## Baseline
- Tạo implementation tối thiểu để quan sát pressure: Hai người có thể đặt cùng một khung giờ nếu chỉ check rồi insert.
