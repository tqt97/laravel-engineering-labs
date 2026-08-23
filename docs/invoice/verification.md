# Verification — Generate Invoice

- Branch chain: `array-baseline` → `issued-snapshot`.
- Invariant: Invoice issued phải là immutable snapshot; tổng = subtotal + tax - discount và dùng integer minor units.
- PHP syntax được kiểm tra trong repository-wide verification pass.
- `php artisan test` yêu cầu Composer/vendor; nếu môi trường không có dependency thì phải ghi BLOCKED, không báo PASS giả.
