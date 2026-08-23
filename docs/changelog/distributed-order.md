# Changelog — Distributed Order Saga

Changelog này mô tả **lý do kiến trúc** chứ không chỉ liệt kê file.

## 1. `baseline`

- **Commit:** `feat(saga): add synchronous distributed checkout baseline`
- **Requirement/Pressure:** Không thể DB rollback qua nhiều service.
- **Branch trước:** `main`
- **Branch hiện tại:** `feat/distributed-order/baseline`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 2. `saga-steps`

- **Commit:** `refactor(saga): model checkout as explicit saga steps`
- **Requirement/Pressure:** Mỗi step có forward action và compensation.
- **Branch trước:** `feat/distributed-order/baseline`
- **Branch hiện tại:** `feat/distributed-order/saga-steps`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.
