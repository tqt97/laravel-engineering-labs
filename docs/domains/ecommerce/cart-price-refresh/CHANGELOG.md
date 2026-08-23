# Changelog — Cart Price Refresh

## Final
- Hoàn thiện executable lab, UI, config, test và database decision.

## Invariant-safe
- Bổ sung `price snapshot + revalidation policy` để bảo vệ `Checkout phải dùng snapshot giá đã được xác nhận, không tin giá client`.

## Baseline
- Mô phỏng implementation trực tiếp để quan sát failure pressure.
