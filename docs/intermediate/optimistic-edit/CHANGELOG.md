# Changelog — Optimistic edit conflict

## Final
- Hoàn thiện executable lab, UI evidence, test, config/env và run guide.
- Ghi rõ invariant, storage decision và production trade-off.

## Invariant phase
- Thêm mechanism bảo vệ: Version column, 409 conflict, merge policy.
- Bổ sung database/runtime note cho failure chính.

## Baseline
- Tạo implementation tối thiểu để quan sát pressure: Hai tab sửa cùng record làm last-write-wins ghi đè im lặng.
