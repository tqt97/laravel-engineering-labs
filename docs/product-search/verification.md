# Verification — Search + Filter sản phẩm

- Branch chain: `query-baseline` → `pagination-indexing`.
- Invariant: Filter nào không được yêu cầu thì không được làm thay đổi tập kết quả; các filter kết hợp theo semantics xác định.
- PHP syntax được kiểm tra trong repository-wide verification pass.
- `php artisan test` yêu cầu Composer/vendor; nếu môi trường không có dependency thì phải ghi BLOCKED, không báo PASS giả.
