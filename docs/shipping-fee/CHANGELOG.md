# Changelog — Shipping Fee Calculator

## Phase 1 — `shipping-fee/single-provider`

### Requirement

Tính phí một hãng.

### Decision

Áp dụng **Single provider** để xử lý pressure của phase này mà vẫn giữ invariant: Cùng shipment input, mỗi provider quote theo contract thống nhất; lựa chọn provider không làm thay đổi quote gốc.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.
