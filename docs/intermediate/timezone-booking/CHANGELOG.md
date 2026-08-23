# Changelog — Timezone booking & DST

## Final
- Hoàn thiện executable lab, UI evidence, test, config/env và run guide.
- Ghi rõ invariant, storage decision và production trade-off.

## Invariant phase
- Thêm mechanism bảo vệ: UTC storage, local display, DST.
- Bổ sung database/runtime note cho failure chính.

## Baseline
- Tạo implementation tối thiểu để quan sát pressure: Lưu local time khiến cùng lịch hiển thị sai khi user ở timezone/DST khác.
