# Verification — Đồng bộ dữ liệu API bên thứ ba

- Branch chain: `raw-api` → `anti-corruption-layer`.
- Invariant: Domain model nội bộ không phụ thuộc field name, enum hay lỗi đặc thù của vendor.
- PHP syntax được kiểm tra trong repository-wide verification pass.
- `php artisan test` yêu cầu Composer/vendor; nếu môi trường không có dependency thì phải ghi BLOCKED, không báo PASS giả.
