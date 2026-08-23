# Changelog — Modular Monolith

Changelog này mô tả **lý do kiến trúc** chứ không chỉ liệt kê file.

## 1. `baseline`

- **Commit:** `feat(modular): add layered monolith coupling example`
- **Requirement/Pressure:** Technical folders dễ tạo cross-domain import khi hệ thống lớn.
- **Branch trước:** `main`
- **Branch hiện tại:** `feat/modular-monolith/baseline`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 2. `business-modules`

- **Commit:** `refactor(modular): organize code around business modules`
- **Requirement/Pressure:** Order/Payment/Inventory trở thành unit ownership.
- **Branch trước:** `feat/modular-monolith/baseline`
- **Branch hiện tại:** `feat/modular-monolith/business-modules`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 3. `ports-adapters`

- **Commit:** `refactor(modular): expose module ports and adapters`
- **Requirement/Pressure:** Module phụ thuộc contract thay vì internals.
- **Branch trước:** `feat/modular-monolith/business-modules`
- **Branch hiện tại:** `feat/modular-monolith/ports-adapters`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 4. `domain-events`

- **Commit:** `feat(modular): communicate modules through explicit events`
- **Requirement/Pressure:** Giảm direct module dependency.
- **Branch trước:** `feat/modular-monolith/ports-adapters`
- **Branch hiện tại:** `feat/modular-monolith/domain-events`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 5. `boundary-tests`

- **Commit:** `test(modular): enforce module dependency boundaries`
- **Requirement/Pressure:** Architecture rule phải được test, không chỉ viết docs.
- **Branch trước:** `feat/modular-monolith/domain-events`
- **Branch hiện tại:** `feat/modular-monolith/boundary-tests`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
