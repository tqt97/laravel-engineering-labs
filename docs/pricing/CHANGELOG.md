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

## 3. `specification`

- **Commit:** `feat(pricing): add discount eligibility specifications`
- **Requirement/Pressure:** Eligibility là predicate business cần tái sử dụng/test.
- **Branch trước:** `feat/pricing/discount-strategy`
- **Branch hiện tại:** `feat/pricing/specification`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 4. `rule-chain`

- **Commit:** `feat(pricing): compose pricing rules in deterministic order`
- **Requirement/Pressure:** Thứ tự rule và stackability phải explicit.
- **Branch trước:** `feat/pricing/specification`
- **Branch hiện tại:** `feat/pricing/rule-chain`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 5. `audit-breakdown`

- **Commit:** `feat(pricing): return auditable pricing breakdown`
- **Requirement/Pressure:** Kết quả cần giải thích rule nào đã áp dụng, không chỉ total.
- **Branch trước:** `feat/pricing/rule-chain`
- **Branch hiện tại:** `feat/pricing/audit-breakdown`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
