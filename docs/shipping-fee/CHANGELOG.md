# Changelog — Shipping Fee Calculator

## Phase 1 — `shipping-fee/single-provider`

### Requirement

Tính phí một hãng.

### Decision

Áp dụng **Single provider** để xử lý pressure của phase này mà vẫn giữ invariant: Cùng shipment input, mỗi provider quote theo contract thống nhất; lựa chọn provider không làm thay đổi quote gốc.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `shipping-fee/provider-strategy`

### Requirement

Chuẩn hóa calculator contract.

### Decision

Áp dụng **Provider Strategy** để xử lý pressure của phase này mà vẫn giữ invariant: Cùng shipment input, mỗi provider quote theo contract thống nhất; lựa chọn provider không làm thay đổi quote gốc.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `shipping-fee/provider-factory`

### Requirement

Resolve calculator theo provider.

### Decision

Áp dụng **Provider Factory** để xử lý pressure của phase này mà vẫn giữ invariant: Cùng shipment input, mỗi provider quote theo contract thống nhất; lựa chọn provider không làm thay đổi quote gốc.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `shipping-fee/selection-policy`

### Requirement

Chọn cheapest/fastest/allowed provider theo policy.

### Decision

Áp dụng **Selection Policy** để xử lý pressure của phase này mà vẫn giữ invariant: Cùng shipment input, mỗi provider quote theo contract thống nhất; lựa chọn provider không làm thay đổi quote gốc.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
