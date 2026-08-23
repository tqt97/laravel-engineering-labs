# Database — cache

## Vai trò persistence

Cache là lớp dẫn xuất; database nguồn giữ truth trong domain tương ứng. Bài này tập trung Redis/cache semantics, không tạo table cache giả.

## Vì sao không tạo table

- Pattern/mechanism của bài không sở hữu durable business state.
- Không tạo database chỉ để repository trông “enterprise”.
- Nếu requirement audit/compliance/history xuất hiện, thiết kế persistence phải được thêm như một phase riêng.


## Factory & Seeder

Final branch có factory/seeder để tái lập dữ liệu demo. Chạy `php artisan migrate:fresh --seed` trước workshop. Seeder được thiết kế idempotent ở mức bootstrap (bỏ qua table đã có dữ liệu); production seeding không được dùng thay migration/backfill.
