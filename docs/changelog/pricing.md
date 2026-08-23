# Changelog — Checkout & Pricing Engine

Changelog này mô tả **lý do kiến trúc** chứ không chỉ liệt kê file.

## 1. `baseline`

- **Commit:** `feat(pricing): add baseline checkout calculation`
- **Requirement/Pressure:** Cộng trừ trực tiếp phù hợp khi chỉ có một rule.
- **Branch trước:** `main`
- **Branch hiện tại:** `feat/pricing/baseline`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 2. `discount-strategy`

- **Commit:** `refactor(pricing): extract discount strategies`
- **Requirement/Pressure:** Các cách tính discount thay đổi độc lập.
- **Branch trước:** `feat/pricing/baseline`
- **Branch hiện tại:** `feat/pricing/discount-strategy`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.
