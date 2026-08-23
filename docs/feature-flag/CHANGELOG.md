# Changelog — Feature Flag

## Phase 1 — `feature-flag/boolean-baseline`

### Requirement

Flag boolean toàn hệ thống.

### Decision

Áp dụng **Boolean baseline** để xử lý pressure của phase này mà vẫn giữ invariant: Cùng flag + actor + configuration phải cho quyết định deterministic trong cùng version cấu hình.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `feature-flag/evaluation-strategy`

### Requirement

Tách cách evaluate.

### Decision

Áp dụng **Evaluation Strategy** để xử lý pressure của phase này mà vẫn giữ invariant: Cùng flag + actor + configuration phải cho quyết định deterministic trong cùng version cấu hình.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `feature-flag/target-specifications`

### Requirement

Target user/tenant/plan.

### Decision

Áp dụng **Target Specifications** để xử lý pressure của phase này mà vẫn giữ invariant: Cùng flag + actor + configuration phải cho quyết định deterministic trong cùng version cấu hình.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `feature-flag/percentage-rollout`

### Requirement

Deterministic hashing + reason code.

### Decision

Áp dụng **Percentage Rollout** để xử lý pressure của phase này mà vẫn giữ invariant: Cùng flag + actor + configuration phải cho quyết định deterministic trong cùng version cấu hình.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
