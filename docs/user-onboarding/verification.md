# Verification — User Onboarding nhiều bước

- Branch chain: `linear-baseline` → `resume-checkpoint`.
- Invariant: Không được đánh dấu completed nếu còn required step; resume phải tiếp tục từ state đã persist.
- PHP syntax được kiểm tra trong repository-wide verification pass.
- `php artisan test` yêu cầu Composer/vendor; nếu môi trường không có dependency thì phải ghi BLOCKED, không báo PASS giả.
