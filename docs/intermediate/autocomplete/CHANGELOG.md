# Changelog — Search autocomplete hiệu quả

## Final
- Hoàn thiện executable lab, UI evidence, test, config/env và run guide.
- Ghi rõ invariant, storage decision và production trade-off.

## Invariant phase
- Thêm mechanism bảo vệ: Debounce, cache, prefix index.
- Bổ sung database/runtime note cho failure chính.

## Baseline
- Tạo implementation tối thiểu để quan sát pressure: Mỗi keystroke gọi API gây tải lớn và response cũ có thể đè response mới.
