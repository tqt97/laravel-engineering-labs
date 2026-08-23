# Database — File Deduplication & Content Addressing

## Vai trò

Database tham gia bảo vệ invariant, không chỉ lưu DTO.

## Tables

- `content_blobs`.
- `blob_references`.

## ERD

```mermaid
erDiagram
    content_blobs ||--o{ blob_references : relates
```

## Database guarantees

- Unique/composite unique bảo vệ duplicate ở race window.
- Index bám query path chính.
- Money dùng integer minor units nếu có monetary field.
- Foreign key chỉ dùng khi lifecycle thực sự cùng ownership.

## Migration

Xem `database/migrations/` trên branch cuối.
