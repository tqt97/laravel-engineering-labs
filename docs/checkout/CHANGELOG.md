# Changelog — Shopping Cart Checkout

## Phase 1 — `checkout/controller-baseline`

### Requirement

Orchestration nằm trong controller.

### Decision

Áp dụng **Controller baseline** để xử lý pressure của phase này mà vẫn giữ invariant: Một checkout chỉ tạo một order; tổng order phải dựa trên cart snapshot đã xác nhận.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `checkout/application-service`

### Requirement

Tạo checkout use-case boundary.

### Decision

Áp dụng **Application Service** để xử lý pressure của phase này mà vẫn giữ invariant: Một checkout chỉ tạo một order; tổng order phải dựa trên cart snapshot đã xác nhận.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `checkout/provider-strategies`

### Requirement

Payment/shipping qua abstractions.

### Decision

Áp dụng **Provider Strategies** để xử lý pressure của phase này mà vẫn giữ invariant: Một checkout chỉ tạo một order; tổng order phải dựa trên cart snapshot đã xác nhận.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `checkout/transaction-boundary`

### Requirement

Chốt local atomicity + explicit external side effects.

### Decision

Áp dụng **Transaction Boundary** để xử lý pressure của phase này mà vẫn giữ invariant: Một checkout chỉ tạo một order; tổng order phải dựa trên cart snapshot đã xác nhận.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
