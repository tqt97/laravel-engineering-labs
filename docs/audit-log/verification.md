# Verification — Audit Log

- Branch chain: `inline-baseline` → `correlation-context`.
- Invariant: Audit event phải bất biến về actor/action/subject/time/context và không được thay đổi business result.
- PHP syntax được kiểm tra trong repository-wide verification pass.
- `php artisan test` yêu cầu Composer/vendor; nếu môi trường không có dependency thì phải ghi BLOCKED, không báo PASS giả.
