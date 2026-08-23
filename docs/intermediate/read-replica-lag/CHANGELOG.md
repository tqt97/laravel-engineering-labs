# Changelog — Read replica lag

## Final
- Hoàn thiện executable lab, UI evidence, test, config/env và run guide.
- Ghi rõ invariant, storage decision và production trade-off.

## Invariant phase
- Thêm mechanism bảo vệ: Sticky read, LSN/version token.
- Bổ sung database/runtime note cho failure chính.

## Baseline
- Tạo implementation tối thiểu để quan sát pressure: Vừa ghi primary xong đọc replica chưa thấy dữ liệu.
