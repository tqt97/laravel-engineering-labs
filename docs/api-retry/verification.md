# Verification — Retry External API

- Branch chain: `direct-client` → `circuit-breaker`.
- Invariant: Chỉ retry failure được phân loại là transient; retry phải bounded và không nhân đôi side effect không idempotent.
- PHP syntax được kiểm tra trong repository-wide verification pass.
- `php artisan test` yêu cầu Composer/vendor; nếu môi trường không có dependency thì phải ghi BLOCKED, không báo PASS giả.
