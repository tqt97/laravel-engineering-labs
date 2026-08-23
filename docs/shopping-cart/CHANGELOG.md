# Changelog — Giỏ hàng

## Phase 1 — `shopping-cart/cart-baseline`

### Requirement

Cộng subtotal trực tiếp.

### Decision

Áp dụng **Cart baseline** để xử lý pressure của phase này mà vẫn giữ invariant: Tổng tiền bằng tổng line item sau rule hợp lệ; cart đã checked-out không được mutate. Tiền dùng integer minor units.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 2 — `shopping-cart/pricing-strategy`

### Requirement

Tách cách tính giá line/cart.

### Decision

Áp dụng **Pricing Strategy** để xử lý pressure của phase này mà vẫn giữ invariant: Tổng tiền bằng tổng line item sau rule hợp lệ; cart đã checked-out không được mutate. Tiền dùng integer minor units.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 3 — `shopping-cart/cart-state`

### Requirement

Khóa mutation theo lifecycle.

### Decision

Áp dụng **Cart State** để xử lý pressure của phase này mà vẫn giữ invariant: Tổng tiền bằng tổng line item sau rule hợp lệ; cart đã checked-out không được mutate. Tiền dùng integer minor units.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.

## Phase 4 — `shopping-cart/pricing-rules`

### Requirement

Ghép rule deterministic và tạo pricing breakdown.

### Decision

Áp dụng **Pricing Rules** để xử lý pressure của phase này mà vẫn giữ invariant: Tổng tiền bằng tổng line item sau rule hợp lệ; cart đã checked-out không được mutate. Tiền dùng integer minor units.

### Training value

Dùng branch này để so sánh với phase trước và thảo luận vì sao abstraction xuất hiện.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
