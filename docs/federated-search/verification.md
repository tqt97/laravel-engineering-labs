# Verification — Search nhiều nguồn

- Branch chain: `single-source` → `ranking-strategy`.
- Invariant: Kết quả từ mọi source được normalize về canonical result trước khi merge/rank.
- PHP syntax được kiểm tra trong repository-wide verification pass.
- `php artisan test` yêu cầu Composer/vendor; nếu môi trường không có dependency thì phải ghi BLOCKED, không báo PASS giả.
