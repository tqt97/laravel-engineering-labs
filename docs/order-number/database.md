# Database — Sinh mã đơn hàng an toàn

## Vai trò

Database tham gia bảo vệ invariant, không chỉ lưu DTO.

## Tables

- `number_sequences`.
- `numbered_orders`.

## ERD

```mermaid
erDiagram
    number_sequences ||--o{ numbered_orders : relates
```

## Database guarantees

- Unique/composite unique bảo vệ duplicate ở race window.
- Index bám query path chính.
- Money dùng integer minor units nếu có monetary field.
- Foreign key chỉ dùng khi lifecycle thực sự cùng ownership.

## Migration

Xem `database/migrations/` trên branch cuối.
