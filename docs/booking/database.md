# Database — booking

## Vai trò persistence

PostgreSQL exclusion constraint là lớp bảo vệ cuối chống booking time-range bị overlap. Application lock giúp giảm conflict nhưng không thay thế constraint.

## Tables

- `booking_rooms`.
- `bookings`.

## ERD

```mermaid
erDiagram
    booking_rooms ||--o{ bookings : contains
```

## Invariant ở database

- Unique key dùng để chặn duplicate ở race window mà application check có thể bỏ lọt.
- Index bám theo query/routing path chính, không thêm index theo cảm tính.
- Foreign key bảo vệ relationship khi aggregate thực sự cùng lifecycle.
- Money lưu bằng integer minor units; không persist binary floating point.

## Migration

Migration mẫu nằm trong `database/migrations/` của branch cuối curriculum.

## Kiểm tra production cần bổ sung

- EXPLAIN/EXPLAIN ANALYZE cho query quan trọng khi có PostgreSQL runtime.
- Migration up/down trên database sạch.
- Concurrent invariant test cho unique/locking/overlap nếu domain có race condition.
- Kiểm tra index bloat và write amplification trước khi thêm composite index mới.


## Factory & Seeder

Final branch có factory/seeder để tái lập dữ liệu demo. Chạy `php artisan migrate:fresh --seed` trước workshop. Seeder được thiết kế idempotent ở mức bootstrap (bỏ qua table đã có dữ liệu); production seeding không được dùng thay migration/backfill.
