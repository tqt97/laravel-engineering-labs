# Changelog — Order Events & Transactional Outbox

Changelog này mô tả **lý do kiến trúc** chứ không chỉ liệt kê file.

## 1. `baseline`

- **Commit:** `feat(order-events): add direct post order side effects`
- **Requirement/Pressure:** Order service gọi mail/inventory/analytics trực tiếp gây coupling.
- **Branch trước:** `main`
- **Branch hiện tại:** `feat/order-events/baseline`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 2. `domain-events`

- **Commit:** `refactor(order-events): publish order placed domain event`
- **Requirement/Pressure:** Observer tách side effects khỏi use case chính.
- **Branch trước:** `feat/order-events/baseline`
- **Branch hiện tại:** `feat/order-events/domain-events`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 3. `queued-listeners`

- **Commit:** `feat(order-events): move event consumers to queue`
- **Requirement/Pressure:** Async giảm request latency nhưng thêm delivery semantics.
- **Branch trước:** `feat/order-events/domain-events`
- **Branch hiện tại:** `feat/order-events/queued-listeners`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 4. `transactional-outbox`

- **Commit:** `feat(order-events): persist outbox message with order transaction`
- **Requirement/Pressure:** Outbox đóng atomicity gap DB commit vs publish.
- **Branch trước:** `feat/order-events/queued-listeners`
- **Branch hiện tại:** `feat/order-events/transactional-outbox`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 5. `idempotent-consumer`

- **Commit:** `feat(order-events): add idempotent outbox consumer contract`
- **Requirement/Pressure:** At-least-once yêu cầu consumer dedupe.
- **Branch trước:** `feat/order-events/transactional-outbox`
- **Branch hiện tại:** `feat/order-events/idempotent-consumer`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
