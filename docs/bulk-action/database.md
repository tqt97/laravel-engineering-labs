# Database — Bulk Action có Partial Result

## Vai trò

Database tham gia bảo vệ invariant, không chỉ lưu DTO.

## Tables

- `bulk_jobs`.
- `bulk_job_items`.

## ERD

```mermaid
erDiagram
    bulk_jobs ||--o{ bulk_job_items : relates
```

## Database guarantees

- Unique/composite unique bảo vệ duplicate ở race window.
- Index bám query path chính.
- Money dùng integer minor units nếu có monetary field.
- Foreign key chỉ dùng khi lifecycle thực sự cùng ownership.

## Migration

Xem `database/migrations/` trên branch cuối.
