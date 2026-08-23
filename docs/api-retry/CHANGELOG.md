# Changelog — Retry External API

## Phase 1 — `api-retry/direct-client`

### Requirement

Gọi API trực tiếp.

### Decision

Áp dụng **Direct client** để xử lý pressure của phase này mà vẫn giữ invariant: Chỉ retry failure được phân loại là transient; retry phải bounded và không nhân đôi side effect không idempotent.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `api-retry/client-decorator`

### Requirement

Bao transport mà không đổi contract.

### Decision

Áp dụng **Client Decorator** để xử lý pressure của phase này mà vẫn giữ invariant: Chỉ retry failure được phân loại là transient; retry phải bounded và không nhân đôi side effect không idempotent.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `api-retry/retry-backoff`

### Requirement

Phân loại transient + bounded backoff.

### Decision

Áp dụng **Retry & Backoff** để xử lý pressure của phase này mà vẫn giữ invariant: Chỉ retry failure được phân loại là transient; retry phải bounded và không nhân đôi side effect không idempotent.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `api-retry/circuit-breaker`

### Requirement

Fail fast khi upstream unhealthy.

### Decision

Áp dụng **Circuit Breaker** để xử lý pressure của phase này mà vẫn giữ invariant: Chỉ retry failure được phân loại là transient; retry phải bounded và không nhân đôi side effect không idempotent.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
