# Changelog — Generate Invoice

## Phase 1 — `invoice/array-baseline`

### Requirement

Tạo invoice bằng array.

### Decision

Áp dụng **Array baseline** để xử lý pressure của phase này mà vẫn giữ invariant: Invoice issued phải là immutable snapshot; tổng = subtotal + tax - discount và dùng integer minor units.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `invoice/invoice-builder`

### Requirement

Builder đảm bảo required parts.

### Decision

Áp dụng **Invoice Builder** để xử lý pressure của phase này mà vẫn giữ invariant: Invoice issued phải là immutable snapshot; tổng = subtotal + tax - discount và dùng integer minor units.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `invoice/calculation-strategy`

### Requirement

Tách tax/rounding strategy.

### Decision

Áp dụng **Calculation Strategy** để xử lý pressure của phase này mà vẫn giữ invariant: Invoice issued phải là immutable snapshot; tổng = subtotal + tax - discount và dùng integer minor units.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `invoice/issued-snapshot`

### Requirement

Freeze invoice + audit calculation breakdown.

### Decision

Áp dụng **Issued Snapshot** để xử lý pressure của phase này mà vẫn giữ invariant: Invoice issued phải là immutable snapshot; tổng = subtotal + tax - discount và dùng integer minor units.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
