# Changelog — Phân quyền tài liệu

## Phase 1 — `document-access/role-baseline`

### Requirement

Kiểm tra role trực tiếp.

### Decision

Áp dụng **Role baseline** để xử lý pressure của phase này mà vẫn giữ invariant: Mọi truy cập tài liệu phải qua cùng authorization boundary; deny rule bắt buộc không được bị rule sau ghi đè.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `document-access/access-policy`

### Requirement

Đưa authorization vào policy.

### Decision

Áp dụng **Access Policy** để xử lý pressure của phase này mà vẫn giữ invariant: Mọi truy cập tài liệu phải qua cùng authorization boundary; deny rule bắt buộc không được bị rule sau ghi đè.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `document-access/access-specifications`

### Requirement

Mô hình hóa owner/team/classification rules.

### Decision

Áp dụng **Specifications** để xử lý pressure của phase này mà vẫn giữ invariant: Mọi truy cập tài liệu phải qua cùng authorization boundary; deny rule bắt buộc không được bị rule sau ghi đè.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `document-access/decision-chain`

### Requirement

Chuỗi rule trả về decision + reason code.

### Decision

Áp dụng **Decision Chain** để xử lý pressure của phase này mà vẫn giữ invariant: Mọi truy cập tài liệu phải qua cùng authorization boundary; deny rule bắt buộc không được bị rule sau ghi đè.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
