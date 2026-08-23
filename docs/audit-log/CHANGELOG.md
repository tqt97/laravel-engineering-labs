# Changelog — Audit Log

## Phase 1 — `audit-log/inline-baseline`

### Requirement

Log audit trực tiếp trong service.

### Decision

Áp dụng **Inline baseline** để xử lý pressure của phase này mà vẫn giữ invariant: Audit event phải bất biến về actor/action/subject/time/context và không được thay đổi business result.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.
