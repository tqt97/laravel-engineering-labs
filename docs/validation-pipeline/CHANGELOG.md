# Changelog — Data Validation nhiều bước

## Phase 1 — `validation-pipeline/validator-baseline`

### Requirement

Validation trong một service.

### Decision

Áp dụng **Validator baseline** để xử lý pressure của phase này mà vẫn giữ invariant: Dữ liệu chỉ được xử lý khi tất cả invariant bắt buộc pass; lỗi phải giữ field/rule/reason rõ.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `validation-pipeline/specifications`

### Requirement

Mỗi business invariant thành specification.

### Decision

Áp dụng **Specifications** để xử lý pressure của phase này mà vẫn giữ invariant: Dữ liệu chỉ được xử lý khi tất cả invariant bắt buộc pass; lỗi phải giữ field/rule/reason rõ.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `validation-pipeline/validation-chain`

### Requirement

Chạy rules theo chain có short-circuit policy.

### Decision

Áp dụng **Validation Chain** để xử lý pressure của phase này mà vẫn giữ invariant: Dữ liệu chỉ được xử lý khi tất cả invariant bắt buộc pass; lỗi phải giữ field/rule/reason rõ.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `validation-pipeline/error-aggregation`

### Requirement

Aggregate structured violations + severity.

### Decision

Áp dụng **Error Aggregation** để xử lý pressure của phase này mà vẫn giữ invariant: Dữ liệu chỉ được xử lý khi tất cả invariant bắt buộc pass; lỗi phải giữ field/rule/reason rõ.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
