# Database — Webhook key rotation

## Ownership

Feature sở hữu relational state vì invariant `multiple key verification window` cần durable state hoặc database guarantee.

- Table: `lab_webhook_key_rotation`
- Migration: `2026_08_23_210044_create_lab_webhook_key_rotation_table.php`
- Fixture model: `App\Models\Fixtures\Levels\Level3\WebhookKeyRotationFixture`
- Factory: `Database\Factories\Levels\Level3\WebhookKeyRotationFactory`
- Seeder: `Database\Seeders\Levels\Level3\WebhookKeyRotationSeeder`

## Schema

| Column | Type | Nullable | Default |
|---|---|---|---|
| `provider` | `string` | Không | — |
| `event_id` | `string` | Không | — |
| `event_version` | `unsignedInteger` | Không | 0 |
| `payload` | `json` | Không | {} |
| `provider` | `index` | Không | — |

`id`, `created_at`, `updated_at` được Laravel migration tạo như infrastructure columns.

## Index / constraint

- Primary key trên `id`.
- Index demo trên `provider` phục vụ lookup chính của scenario.
- Production phải nâng thành `UNIQUE`, composite key, exclusion/check constraint hoặc FK khi chính invariant yêu cầu; application `exists()` không thay thế atomic DB guarantee.

## ERD

```mermaid
erDiagram
    LAB_WEBHOOK_KEY_ROTATION {
        bigint id PK
        string provider "lookup / business key"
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
php artisan db:seed --class='Database\Seeders\Levels\Level3\WebhookKeyRotationSeeder'
```

Fixture chỉ phục vụ demo/training; không phải production seed data.
