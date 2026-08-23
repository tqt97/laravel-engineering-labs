# Changelog — Inventory Consistency

Changelog này mô tả **lý do kiến trúc** chứ không chỉ liệt kê file.

## 1. `baseline`

- **Commit:** `feat(inventory): add naive stock decrement baseline`
- **Requirement/Pressure:** Đọc rồi decrement dễ oversell dưới concurrency.
- **Branch trước:** `main`
- **Branch hiện tại:** `feat/inventory/baseline`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 2. `repository-boundary`

- **Commit:** `refactor(inventory): introduce inventory persistence boundary`
- **Requirement/Pressure:** Repository chỉ xuất hiện khi persistence boundary thực sự cần thay thế/test.
- **Branch trước:** `feat/inventory/baseline`
- **Branch hiện tại:** `feat/inventory/repository-boundary`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 3. `specification`

- **Commit:** `feat(inventory): model reservable stock specification`
- **Requirement/Pressure:** Rule đủ hàng/được phép reserve trở thành domain predicate.
- **Branch trước:** `feat/inventory/repository-boundary`
- **Branch hiện tại:** `feat/inventory/specification`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 4. `reservation`

- **Commit:** `feat(inventory): separate reservation from final stock deduction`
- **Requirement/Pressure:** Reservation giảm thời gian giữ transaction và model pending stock.
- **Branch trước:** `feat/inventory/specification`
- **Branch hiện tại:** `feat/inventory/reservation`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 5. `concurrency-control`

- **Commit:** `feat(inventory): enforce stock concurrency invariant`
- **Requirement/Pressure:** Atomic update/version/constraint bảo vệ oversell.
- **Branch trước:** `feat/inventory/reservation`
- **Branch hiện tại:** `feat/inventory/concurrency-control`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
