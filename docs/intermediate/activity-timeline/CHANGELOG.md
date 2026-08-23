# Changelog — Recent activity / timeline ổn định

## Final
- Hoàn thiện executable lab, UI evidence, test, config/env và run guide.
- Ghi rõ invariant, storage decision và production trade-off.

## Invariant phase
- Thêm mechanism bảo vệ: Cursor pagination, stable ordering.
- Bổ sung database/runtime note cho failure chính.

## Baseline
- Tạo implementation tối thiểu để quan sát pressure: Offset pagination bị skip/duplicate khi event mới chèn vào đầu feed.
