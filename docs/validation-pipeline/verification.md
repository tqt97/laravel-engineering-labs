# Verification — Data Validation nhiều bước

- Branch chain: `validator-baseline` → `error-aggregation`.
- Invariant: Dữ liệu chỉ được xử lý khi tất cả invariant bắt buộc pass; lỗi phải giữ field/rule/reason rõ.
- PHP syntax được kiểm tra trong repository-wide verification pass.
- `php artisan test` yêu cầu Composer/vendor; nếu môi trường không có dependency thì phải ghi BLOCKED, không báo PASS giả.
