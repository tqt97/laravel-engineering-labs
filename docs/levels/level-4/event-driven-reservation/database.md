# Database — Event-driven reservation

## Ownership

Feature sở hữu relational state vì invariant `events, idempotent consumer` cần durable state hoặc database guarantee.

- Table: `lab_event_driven_reservation`
- Migration: `2026_08_23_210058_create_lab_event_driven_reservation_table.php`
- Fixture model: `App\Models\Fixtures\Levels\Level4\EventDrivenReservationFixture`
- Factory: `Database\Factories\Levels\Level4\EventDrivenReservationFactory`
- Seeder: `Database\Seeders\Levels\Level4\EventDrivenReservationSeeder`

## Schema

| Column | Type | Nullable | Default |
|---|---|---|---|
| `resource_key` | `string` | Không | — |
| `quantity` | `integer` | Không | 0 |
| `status` | `string` | Không | — |
| `expires_at` | `timestamp` | Có | — |
| `resource_key` | `index` | Không | — |

`id`, `created_at`, `updated_at` được Laravel migration tạo như infrastructure columns.

## Index / constraint

- Primary key trên `id`.
- Index demo trên `resource_key` phục vụ lookup chính của scenario.
- Production phải nâng thành `UNIQUE`, composite key, exclusion/check constraint hoặc FK khi chính invariant yêu cầu; application `exists()` không thay thế atomic DB guarantee.

## ERD

```mermaid
erDiagram
    LAB_EVENT_DRIVEN_RESERVATION {
        bigint id PK
        string resource_key "lookup / business key"
        timestamp created_at
        timestamp updated_at
    }
```

## Transaction & concurrency boundary

- Transaction chỉ bao quanh state mutation cần atomicity; không giữ DB lock trong lúc gọi external API.
- Nếu case có concurrent writers, production lab phải chạy PostgreSQL multi-worker và quan sát affected rows/lock/version evidence.
- Retry transaction phải bounded và chỉ áp dụng cho transient/deadlock serialization failures phù hợp.

## Query/index review

Trước production:

1. Liệt kê query path thực tế.
2. Chạy `EXPLAIN (ANALYZE, BUFFERS)` trên PostgreSQL.
3. Kiểm tra selectivity/hot key/lock wait.
4. Chỉ thêm index khi access pattern chứng minh cần thiết.

## Fixture

```bash
php artisan migrate:fresh
php artisan db:seed --class='Database\Seeders\Levels\Level4\EventDrivenReservationSeeder'
```

Fixture chỉ phục vụ demo/training; không phải production seed data.
