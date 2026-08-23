# Verification — Password Reset / OTP

- Branch chain: `email-baseline` → `attempt-rate-limit`.
- Invariant: OTP single-use, hết hạn, giới hạn attempts; verify thành công phải consume token atomically.
- PHP syntax được kiểm tra trong repository-wide verification pass.
- `php artisan test` yêu cầu Composer/vendor; nếu môi trường không có dependency thì phải ghi BLOCKED, không báo PASS giả.
