# Database — Subscription Renewal & Dunning

## Vai trò

Database tham gia bảo vệ invariant, không chỉ lưu DTO.

## Tables

- `subscriptions`.
- `renewal_attempts`.

## ERD

```mermaid
erDiagram
    subscriptions ||--o{ renewal_attempts : relates
```

## Database guarantees

- Unique/composite unique bảo vệ duplicate ở race window.
- Index bám query path chính.
- Money dùng integer minor units nếu có monetary field.
- Foreign key chỉ dùng khi lifecycle thực sự cùng ownership.

## Migration

Xem `database/migrations/` trên branch cuối.
