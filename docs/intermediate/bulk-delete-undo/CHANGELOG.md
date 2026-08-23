# Changelog — Bulk delete có undo window

## Final
- Hoàn thiện executable lab, UI evidence, test, config/env và run guide.
- Ghi rõ invariant, storage decision và production trade-off.

## Invariant phase
- Thêm mechanism bảo vệ: Soft delete batch, undo token, expiry.
- Bổ sung database/runtime note cho failure chính.

## Baseline
- Tạo implementation tối thiểu để quan sát pressure: User xóa nhầm hàng trăm record cần cơ hội hoàn tác có giới hạn.
