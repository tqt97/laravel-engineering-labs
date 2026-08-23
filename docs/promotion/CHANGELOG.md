# Changelog — Coupon / Promotion

## Phase 1 — `promotion/coupon-baseline`

### Requirement

Một coupon được hard-code.

### Decision

Áp dụng **Coupon baseline** để xử lý pressure của phase này mà vẫn giữ invariant: Promotion không bao giờ làm tổng tiền âm; rule eligibility và calculation phải deterministic với cùng input.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `promotion/discount-strategy`

### Requirement

Tách cách giảm tiền/phần trăm.

### Decision

Áp dụng **Discount Strategy** để xử lý pressure của phase này mà vẫn giữ invariant: Promotion không bao giờ làm tổng tiền âm; rule eligibility và calculation phải deterministic với cùng input.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `promotion/eligibility-spec`

### Requirement

Tách điều kiện đủ tiêu chuẩn.

### Decision

Áp dụng **Eligibility Specification** để xử lý pressure của phase này mà vẫn giữ invariant: Promotion không bao giờ làm tổng tiền âm; rule eligibility và calculation phải deterministic với cùng input.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `promotion/promotion-chain`

### Requirement

Xác định stacking/exclusive rule và breakdown.

### Decision

Áp dụng **Promotion Chain** để xử lý pressure của phase này mà vẫn giữ invariant: Promotion không bao giờ làm tổng tiền âm; rule eligibility và calculation phải deterministic với cùng input.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
