# Changelog — Coupon usage limit dưới concurrency

## Final
- Hoàn thiện executable lab, UI evidence, test, config/env và run guide.
- Ghi rõ invariant, storage decision và production trade-off.

## Invariant phase
- Thêm mechanism bảo vệ: Atomic counter, unique redemption.
- Bổ sung database/runtime note cho failure chính.

## Baseline
- Tạo implementation tối thiểu để quan sát pressure: Còn một lượt coupon nhưng nhiều checkout cùng dùng.
