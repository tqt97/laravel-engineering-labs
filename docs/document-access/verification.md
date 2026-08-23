# Verification — Phân quyền tài liệu

- Branch chain: `role-baseline` → `decision-chain`.
- Invariant: Mọi truy cập tài liệu phải qua cùng authorization boundary; deny rule bắt buộc không được bị rule sau ghi đè.
- PHP syntax được kiểm tra trong repository-wide verification pass.
- `php artisan test` yêu cầu Composer/vendor; nếu môi trường không có dependency thì phải ghi BLOCKED, không báo PASS giả.
