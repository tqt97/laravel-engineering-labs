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
