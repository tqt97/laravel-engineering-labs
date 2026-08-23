# Verification — Giỏ hàng

- Branch chain: `cart-baseline` → `pricing-rules`.
- Invariant: Tổng tiền bằng tổng line item sau rule hợp lệ; cart đã checked-out không được mutate. Tiền dùng integer minor units.
- PHP syntax được kiểm tra trong repository-wide verification pass.
- `php artisan test` yêu cầu Composer/vendor; nếu môi trường không có dependency thì phải ghi BLOCKED, không báo PASS giả.
