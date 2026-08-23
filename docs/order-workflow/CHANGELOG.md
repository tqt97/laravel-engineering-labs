# Changelog — Order Workflow

Changelog này mô tả **lý do kiến trúc** chứ không chỉ liệt kê file.

## 1. `baseline`

- **Commit:** `feat(order-workflow): add naive order workflow`
- **Requirement/Pressure:** Service procedural dễ hiểu lúc ít trạng thái.
- **Branch trước:** `main`
- **Branch hiện tại:** `feat/order-workflow/baseline`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 2. `state-machine`

- **Commit:** `refactor(order-workflow): model explicit order state transitions`
- **Requirement/Pressure:** State transition trở thành business invariant có thể test.
- **Branch trước:** `feat/order-workflow/baseline`
- **Branch hiện tại:** `feat/order-workflow/state-machine`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 3. `commands`

- **Commit:** `refactor(order-workflow): express order actions as commands`
- **Requirement/Pressure:** Command tách intent khỏi transport/controller.
- **Branch trước:** `feat/order-workflow/state-machine`
- **Branch hiện tại:** `feat/order-workflow/commands`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 4. `domain-events`

- **Commit:** `feat(order-workflow): publish domain events after transitions`
- **Requirement/Pressure:** Observer giảm coupling với email/analytics/notification.
- **Branch trước:** `feat/order-workflow/commands`
- **Branch hiện tại:** `feat/order-workflow/domain-events`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 5. `orchestration`

- **Commit:** `feat(order-workflow): add explicit workflow orchestrator`
- **Requirement/Pressure:** Orchestrator làm rõ step, failure và compensation boundary.
- **Branch trước:** `feat/order-workflow/domain-events`
- **Branch hiện tại:** `feat/order-workflow/orchestration`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
