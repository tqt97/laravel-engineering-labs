# Changelog — Coupon / Promotion

## Phase 1 — `promotion/coupon-baseline`

### Requirement

Một coupon được hard-code.

### Decision

Áp dụng **Coupon baseline** để xử lý pressure của phase này mà vẫn giữ invariant: Promotion không bao giờ làm tổng tiền âm; rule eligibility và calculation phải deterministic với cùng input.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.
