# Changelog — Audit Log

## Phase 1 — `audit-log/inline-baseline`

### Requirement

Log audit trực tiếp trong service.

### Decision

Áp dụng **Inline baseline** để xử lý pressure của phase này mà vẫn giữ invariant: Audit event phải bất biến về actor/action/subject/time/context và không được thay đổi business result.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `audit-log/domain-observer`

### Requirement

Phát event và observer ghi audit.

### Decision

Áp dụng **Domain Observer** để xử lý pressure của phase này mà vẫn giữ invariant: Audit event phải bất biến về actor/action/subject/time/context và không được thay đổi business result.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `audit-log/service-decorator`

### Requirement

Bao command/service cần audit.

### Decision

Áp dụng **Service Decorator** để xử lý pressure của phase này mà vẫn giữ invariant: Audit event phải bất biến về actor/action/subject/time/context và không được thay đổi business result.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `audit-log/correlation-context`

### Requirement

Chuẩn hóa actor/correlation/reason metadata.

### Decision

Áp dụng **Correlation Context** để xử lý pressure của phase này mà vẫn giữ invariant: Audit event phải bất biến về actor/action/subject/time/context và không được thay đổi business result.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
