# Verification — Rate Limit theo gói user

- Branch chain: `fixed-baseline` → `distributed-limit`.
- Invariant: Một actor không được vượt quota của window; quyết định limit phải nhất quán giữa nhiều application instance.
- PHP syntax được kiểm tra trong repository-wide verification pass.
- `php artisan test` yêu cầu Composer/vendor; nếu môi trường không có dependency thì phải ghi BLOCKED, không báo PASS giả.
