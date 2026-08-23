# Verification — Export dữ liệu dung lượng lớn

- Branch chain: `all-baseline` → `queued-parts`.
- Invariant: Mỗi record phải được export đúng một lần trong snapshot logic đã chọn; memory không tăng tuyến tính theo số record.
- PHP syntax được kiểm tra trong repository-wide verification pass.
- `php artisan test` yêu cầu Composer/vendor; nếu môi trường không có dependency thì phải ghi BLOCKED, không báo PASS giả.
