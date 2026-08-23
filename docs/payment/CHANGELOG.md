# Changelog — Payment Processing

Changelog này mô tả **lý do kiến trúc** chứ không chỉ liệt kê file.

## 1. `vnpay-baseline`

- **Commit:** `feat(payment): add VNPay baseline payment service`
- **Requirement/Pressure:** Một provider duy nhất chưa cần pattern.
- **Branch trước:** `main`
- **Branch hiện tại:** `feat/payment/vnpay-baseline`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 2. `gateway-strategy`

- **Commit:** `refactor(payment): extract payment gateway strategy`
- **Requirement/Pressure:** Nhiều gateway tạo behavior variation; Strategy cô lập từng provider.
- **Branch trước:** `feat/payment/vnpay-baseline`
- **Branch hiện tại:** `feat/payment/gateway-strategy`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 3. `state-machine`

- **Commit:** `feat(payment): enforce payment state transitions`
- **Requirement/Pressure:** Payment có lifecycle và invariant; State Machine ngăn transition sai.
- **Branch trước:** `feat/payment/gateway-strategy`
- **Branch hiện tại:** `feat/payment/state-machine`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 4. `idempotent-webhook`

- **Commit:** `feat(payment): handle provider webhook idempotently`
- **Requirement/Pressure:** Webhook có thể duplicate/out-of-order; idempotency bảo vệ side effect.
- **Branch trước:** `feat/payment/state-machine`
- **Branch hiện tại:** `feat/payment/idempotent-webhook`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 5. `reconciliation`

- **Commit:** `feat(payment): add payment reconciliation workflow`
- **Requirement/Pressure:** Provider và local state có thể lệch; reconciliation phát hiện và sửa sai lệch.
- **Branch trước:** `feat/payment/idempotent-webhook`
- **Branch hiện tại:** `feat/payment/reconciliation`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
