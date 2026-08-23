# Database — Download one-time token

## Ownership

Feature sở hữu relational state vì invariant `signed token, expiry, consume-once` cần durable state hoặc database guarantee.

- Table: `lab_download_one_time_token`
- Migration: `2026_08_23_210010_create_lab_download_one_time_token_table.php`
- Fixture model: `App\Models\Fixtures\Levels\Level1\DownloadOneTimeTokenFixture`
- Factory: `Database\Factories\Levels\Level1\DownloadOneTimeTokenFactory`
- Seeder: `Database\Seeders\Levels\Level1\DownloadOneTimeTokenSeeder`

## Schema

| Column | Type | Nullable | Default |
|---|---|---|---|
| `subject_key` | `string` | Không | — |
| `token_hash` | `string` | Không | — |
| `expires_at` | `timestamp` | Có | — |
| `consumed_at` | `timestamp` | Có | — |
| `subject_key` | `index` | Không | — |

`id`, `created_at`, `updated_at` được Laravel migration tạo như infrastructure columns.

## Index / constraint

- Primary key trên `id`.
- Index demo trên `subject_key` phục vụ lookup chính của scenario.
- Production phải nâng thành `UNIQUE`, composite key, exclusion/check constraint hoặc FK khi chính invariant yêu cầu; application `exists()` không thay thế atomic DB guarantee.

## ERD

```mermaid
erDiagram
    LAB_DOWNLOAD_ONE_TIME_TOKEN {
        bigint id PK
        string subject_key "lookup / business key"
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
php artisan db:seed --class='Database\Seeders\Levels\Level1\DownloadOneTimeTokenSeeder'
```

Fixture chỉ phục vụ demo/training; không phải production seed data.
