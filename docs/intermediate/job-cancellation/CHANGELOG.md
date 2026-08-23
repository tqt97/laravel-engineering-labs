# Changelog — Cancel long-running job

## Final
- Hoàn thiện executable lab, UI evidence, test, config/env và run guide.
- Ghi rõ invariant, storage decision và production trade-off.

## Invariant phase
- Thêm mechanism bảo vệ: Cooperative cancellation, checkpoint.
- Bổ sung database/runtime note cho failure chính.

## Baseline
- Tạo implementation tối thiểu để quan sát pressure: User muốn dừng job nhưng worker đang xử lý hàng nghìn item.
