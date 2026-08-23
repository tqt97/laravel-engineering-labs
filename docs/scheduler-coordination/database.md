# Database — Scheduler Coordination & Distributed Lock

Core flow của curriculum này không sở hữu relational state riêng. Không tạo table chỉ để minh họa pattern. Nếu requirement audit/history xuất hiện, persistence phải được thêm như một phase mới.


## Factory & Seeder

Final branch có factory/seeder để tái lập dữ liệu demo. Chạy `php artisan migrate:fresh --seed` trước workshop. Seeder được thiết kế idempotent ở mức bootstrap (bỏ qua table đã có dữ liệu); production seeding không được dùng thay migration/backfill.
