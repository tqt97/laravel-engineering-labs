# Verification — Coupon / Promotion

- Branch chain: `coupon-baseline` → `promotion-chain`.
- Invariant: Promotion không bao giờ làm tổng tiền âm; rule eligibility và calculation phải deterministic với cùng input.
- PHP syntax được kiểm tra trong repository-wide verification pass.
- `php artisan test` yêu cầu Composer/vendor; nếu môi trường không có dependency thì phải ghi BLOCKED, không báo PASS giả.
