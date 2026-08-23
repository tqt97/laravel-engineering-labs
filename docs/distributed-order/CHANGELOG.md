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

## 3. `compensation`

- **Commit:** `feat(saga): add compensation path for failed checkout`
- **Requirement/Pressure:** Failure sau một phần thành công cần semantic undo.
- **Branch trước:** `feat/distributed-order/saga-steps`
- **Branch hiện tại:** `feat/distributed-order/compensation`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 4. `process-manager`

- **Commit:** `feat(saga): persist saga process manager state`
- **Requirement/Pressure:** Workflow dài cần durable state và correlation id.
- **Branch trước:** `feat/distributed-order/compensation`
- **Branch hiện tại:** `feat/distributed-order/process-manager`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 5. `idempotent-messages`

- **Commit:** `feat(saga): make saga message handling idempotent`
- **Requirement/Pressure:** Message duplicate/out-of-order không được tạo side effect lặp.
- **Branch trước:** `feat/distributed-order/process-manager`
- **Branch hiện tại:** `feat/distributed-order/idempotent-messages`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
