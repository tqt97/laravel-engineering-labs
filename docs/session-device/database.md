# Database — Quản lý Session & Thiết bị đăng nhập

## Vai trò

Database tham gia bảo vệ invariant, không chỉ lưu DTO.

## Tables

- `user_devices`.
- `user_sessions`.

## ERD

```mermaid
erDiagram
    user_devices ||--o{ user_sessions : relates
```

## Database guarantees

- Unique/composite unique bảo vệ duplicate ở race window.
- Index bám query path chính.
- Money dùng integer minor units nếu có monetary field.
- Foreign key chỉ dùng khi lifecycle thực sự cùng ownership.

## Migration

Xem `database/migrations/` trên branch cuối.
