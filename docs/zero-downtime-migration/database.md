# Database — Zero-downtime Database Migration

## Vai trò

Database tham gia bảo vệ invariant, không chỉ lưu DTO.

## Tables

- `migration_demo_customers`.

## ERD

```mermaid
erDiagram
    migration_demo_customers { bigint id }
```

## Database guarantees

- Unique/composite unique bảo vệ duplicate ở race window.
- Index bám query path chính.
- Money dùng integer minor units nếu có monetary field.
- Foreign key chỉ dùng khi lifecycle thực sự cùng ownership.

## Migration

Xem `database/migrations/` trên branch cuối.
