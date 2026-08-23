# Verification — Shopping Cart Checkout

- Branch chain: `controller-baseline` → `transaction-boundary`.
- Invariant: Một checkout chỉ tạo một order; tổng order phải dựa trên cart snapshot đã xác nhận.
- PHP syntax được kiểm tra trong repository-wide verification pass.
- `php artisan test` yêu cầu Composer/vendor; nếu môi trường không có dependency thì phải ghi BLOCKED, không báo PASS giả.
