# Changelog — Rate Limit theo gói user

## Phase 1 — `plan-rate-limit/fixed-baseline`

### Requirement

Một limit cho tất cả.

### Decision

Áp dụng **Fixed baseline** để xử lý pressure của phase này mà vẫn giữ invariant: Một actor không được vượt quota của window; quyết định limit phải nhất quán giữa nhiều application instance.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `plan-rate-limit/plan-policy`

### Requirement

Resolve quota theo plan.

### Decision

Áp dụng **Plan Policy** để xử lý pressure của phase này mà vẫn giữ invariant: Một actor không được vượt quota của window; quyết định limit phải nhất quán giữa nhiều application instance.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `plan-rate-limit/limiter-strategy`

### Requirement

Tách fixed/sliding/token semantics.

### Decision

Áp dụng **Limiter Strategy** để xử lý pressure của phase này mà vẫn giữ invariant: Một actor không được vượt quota của window; quyết định limit phải nhất quán giữa nhiều application instance.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `plan-rate-limit/distributed-limit`

### Requirement

Thiết kế shared counter + retry-after metadata.

### Decision

Áp dụng **Distributed Limit** để xử lý pressure của phase này mà vẫn giữ invariant: Một actor không được vượt quota của window; quyết định limit phải nhất quán giữa nhiều application instance.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
