# Verification — Feature Flag

- Branch chain: `boolean-baseline` → `percentage-rollout`.
- Invariant: Cùng flag + actor + configuration phải cho quyết định deterministic trong cùng version cấu hình.
- PHP syntax được kiểm tra trong repository-wide verification pass.
- `php artisan test` yêu cầu Composer/vendor; nếu môi trường không có dependency thì phải ghi BLOCKED, không báo PASS giả.
