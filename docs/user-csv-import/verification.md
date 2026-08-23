# Verification — Import user từ CSV

- Branch chain: `csv-baseline` → `row-pipeline`.
- Invariant: Một row invalid không được âm thầm biến thành user sai; mỗi row phải có result/error xác định.
- PHP syntax được kiểm tra trong repository-wide verification pass.
- `php artisan test` yêu cầu Composer/vendor; nếu môi trường không có dependency thì phải ghi BLOCKED, không báo PASS giả.
