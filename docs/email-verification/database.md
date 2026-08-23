# Database — Email Verification Token Lifecycle

## Vai trò

Database tham gia bảo vệ invariant, không chỉ lưu DTO.

## Tables

- `email_verification_tokens`.

## ERD

```mermaid
erDiagram
    email_verification_tokens { bigint id }
```

## Database guarantees

- Unique/composite unique bảo vệ duplicate ở race window.
- Index bám query path chính.
- Money dùng integer minor units nếu có monetary field.
- Foreign key chỉ dùng khi lifecycle thực sự cùng ownership.

## Migration

Xem `database/migrations/` trên branch cuối.
